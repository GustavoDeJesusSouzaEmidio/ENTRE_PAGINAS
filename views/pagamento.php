<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($itensCarrinho) || !is_array($itensCarrinho)) {
    $itensCarrinho = [];
}

$total = isset($total) ? (float) $total : 0;

if (!function_exists('pagamentoEsc')) {
    function pagamentoEsc($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('pagamentoReal')) {
    function pagamentoReal($valor): string
    {
        return 'R$ ' . number_format((float) $valor, 2, ',', '.');
    }
}

$chavePix = 'pix-demo@entrepaginas.local';
$qrConteudo = 'ENTRE PAGINAS PAGAMENTO PIX ' . number_format($total, 2, '.', '');
$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . rawurlencode($qrConteudo);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento | Entre Páginas</title>
    <link rel="icon" type="image/png" href="/entre_paginas/public/assets/favicon.png">
    <link rel="stylesheet" href="/entre_paginas/public/assets/css/cliente-layout.css">

    <style>
        :root {
            --fundo: #f5f0e8;
            --topo: #D6B49A;
            --vinho: #8a2c22;
            --vinho-hover: #62241b;
            --branco: #ffffff;
            --pessego: #FFE7D7;
            --texto: #342820;
            --cinza: #6d625a;
            --borda: #e3d3c6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--fundo);
            color: var(--texto);
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            width: min(1120px, 92%);
            margin: 35px auto 55px;
        }

        .etapas {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 22px auto 0;
            color: var(--cinza);
            font-size: 13px;
        }

        .etapa-atual {
            color: var(--vinho);
            font-weight: bold;
        }

        .titulo-pagina {
            margin-bottom: 25px;
        }

        .titulo-pagina h1 {
            margin: 0 0 9px;
            color: var(--vinho-hover);
            font-size: clamp(27px, 4vw, 36px);
        }

        .titulo-pagina p {
            margin: 0;
            color: var(--cinza);
            line-height: 1.6;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(280px, .9fr);
            gap: 24px;
            align-items: start;
        }

        .painel {
            min-width: 0;
            padding: 25px;
            background: var(--branco);
            border: 1px solid var(--borda);
            border-radius: 15px;
            box-shadow: 0 5px 22px #0000000d;
        }

        .painel h2 {
            margin: 0 0 8px;
            color: var(--vinho-hover);
            font-size: 21px;
        }

        .subtitulo {
            margin: 0 0 22px;
            color: var(--cinza);
            font-size: 14px;
            line-height: 1.55;
        }

        .opcoes {
            display: grid;
            gap: 12px;
        }

        .opcao {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            border: 1px solid var(--borda);
            border-radius: 11px;
            background: #fff;
            cursor: pointer;
            transition: border-color .2s, background .2s;
        }

        .opcao:hover {
            border-color: #bd9284;
            background: #fffaf7;
        }

        .opcao.selecionada {
            border: 2px solid var(--vinho);
            background: #fff7f2;
            padding: 15px;
        }

        .opcao input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--vinho);
            flex-shrink: 0;
        }

        .icone-pagamento {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--pessego);
            color: var(--vinho);
            font-size: 20px;
            font-weight: bold;
        }

        .texto-opcao {
            flex: 1;
            min-width: 0;
        }

        .texto-opcao strong {
            display: block;
            margin-bottom: 5px;
            font-size: 15px;
        }

        .texto-opcao small {
            color: var(--cinza);
            line-height: 1.4;
        }

        .detalhes-pagamento {
            display: none;
            margin-top: 20px;
            padding: 21px;
            border: 1px solid var(--borda);
            border-radius: 11px;
            background: #fffdfb;
        }

        .detalhes-pagamento.visivel {
            display: block;
        }

        .detalhes-pagamento h3 {
            margin: 0 0 8px;
            color: var(--vinho-hover);
            font-size: 18px;
        }

        .detalhes-pagamento p {
            color: var(--cinza);
            font-size: 14px;
            line-height: 1.6;
        }

        .pix-conteudo {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-top: 18px;
        }

        .pix-qr {
            width: 160px;
            height: 160px;
            flex-shrink: 0;
            padding: 8px;
            object-fit: contain;
            border: 1px solid var(--borda);
            border-radius: 10px;
            background: white;
        }

        .chave-label {
            display: block;
            margin-bottom: 7px;
            color: var(--cinza);
            font-size: 12px;
            font-weight: bold;
        }

        .chave-pix {
            margin-bottom: 12px;
            padding: 12px;
            overflow-wrap: anywhere;
            border: 1px solid var(--borda);
            border-radius: 8px;
            background: white;
            font-size: 14px;
        }

        .botao-secundario {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--vinho);
            border-radius: 8px;
            background: white;
            color: var(--vinho);
            font-weight: bold;
            cursor: pointer;
        }

        .botao-secundario:hover {
            background: var(--pessego);
        }

        .campos-cartao {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 17px;
        }

        .campo {
            min-width: 0;
        }

        .campo-largo {
            grid-column: 1 / -1;
        }

        .campo label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .campo input {
            width: 100%;
            min-width: 0;
            padding: 12px 13px;
            border: 1px solid var(--borda);
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font-size: 15px;
            outline: none;
        }

        .campo input:focus {
            border-color: var(--vinho);
            box-shadow: 0 0 0 3px #62241b12;
        }

        .resumo {
            position: sticky;
            top: 20px;
        }

        .resumo h2 {
            margin-bottom: 22px;
        }

        .lista-itens {
            display: grid;
            gap: 17px;
            margin-bottom: 22px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            font-size: 14px;
            line-height: 1.45;
        }

        .item-nome {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .item-nome small {
            display: block;
            margin-top: 4px;
            color: var(--cinza);
        }

        .item-preco {
            white-space: nowrap;
            font-weight: bold;
        }

        .linha {
            height: 1px;
            margin: 18px 0;
            background: var(--borda);
        }

        .total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 16px;
            font-weight: bold;
        }

        .total strong {
            color: var(--vinho);
            font-size: 23px;
            white-space: nowrap;
        }

        .botao-finalizar {
            width: 100%;
            margin-top: 24px;
            padding: 15px 18px;
            border: none;
            border-radius: 8px;
            background: var(--vinho);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .botao-finalizar:hover {
            background: var(--vinho-hover);
            transform: translateY(-1px);
        }

        .botao-finalizar:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
        }

        .seguranca {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 15px;
            color: var(--cinza);
            font-size: 12px;
            text-align: center;
        }

        .voltar {
            display: inline-block;
            margin-top: 22px;
            color: var(--vinho);
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .voltar:hover {
            text-decoration: underline;
        }

        @media (max-width: 760px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .resumo {
                position: static;
            }

            .painel {
                padding: 20px;
            }
        }

        @media (max-width: 440px) {
            main {
                width: 94%;
                margin-top: 25px;
            }

            .etapas {
                gap: 7px;
                font-size: 12px;
            }

            .pix-conteudo {
                flex-direction: column;
                align-items: stretch;
            }

            .pix-qr {
                align-self: center;
            }

            .campos-cartao {
                grid-template-columns: 1fr;
            }

            .campo-largo {
                grid-column: auto;
            }

            .painel {
                padding: 16px;
            }

            .total strong {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/layouts/header.php'; ?>

<nav class="etapas" aria-label="Etapas da compra">
    <span>Carrinho</span>
    <span>›</span>
    <span>Entrega</span>
    <span>›</span>
    <span class="etapa-atual">Pagamento</span>
</nav>

<main>
    <div class="titulo-pagina">
        <h1>Finalizar pedido</h1>
        <p>Escolha a forma de pagamento para concluir sua compra.</p>
    </div>

    <form id="formPagamento"
          method="POST"
          action="/entre_paginas/index.php?controller=loja&amp;action=confirmarPagamento">

        <div class="layout">
            <section class="painel">
                <h2>Forma de pagamento</h2>
                <p class="subtitulo">Selecione uma das opções abaixo.</p>

                <div class="opcoes">
                    <label class="opcao selecionada" data-opcao="pix">
                        <input type="radio" name="forma_pagamento" value="pix" checked>
                        <span class="icone-pagamento">▦</span>
                        <span class="texto-opcao">
                            <strong>Pix</strong>
                            <small>Pagamento instantâneo</small>
                        </span>
                    </label>

                    <label class="opcao" data-opcao="cartao">
                        <input type="radio" name="forma_pagamento" value="cartao">
                        <span class="icone-pagamento">▤</span>
                        <span class="texto-opcao">
                            <strong>Cartão</strong>
                            <small>Crédito ou débito</small>
                        </span>
                    </label>

                    <label class="opcao" data-opcao="dinheiro">
                        <input type="radio" name="forma_pagamento" value="dinheiro">
                        <span class="icone-pagamento">R$</span>
                        <span class="texto-opcao">
                            <strong>Dinheiro</strong>
                            <small>Pagamento na entrega</small>
                        </span>
                    </label>
                </div>

                <div class="detalhes-pagamento visivel" id="detalhesPix">
                    <h3>Pagamento via Pix</h3>
                    <p>Escaneie o QR Code com o aplicativo do seu banco ou copie a chave Pix.</p>

                    <div class="pix-conteudo">
                        <img class="pix-qr"
                             src="<?= pagamentoEsc($qrUrl) ?>"
                             alt="QR Code demonstrativo do Pix">

                        <div style="flex: 1; min-width: 0;">
                            <span class="chave-label">Chave Pix demonstrativa</span>
                            <div class="chave-pix" id="chavePix"><?= pagamentoEsc($chavePix) ?></div>
                            <button type="button" class="botao-secundario" id="copiarPix">
                                Copiar chave Pix
                            </button>
                        </div>
                    </div>

                    <p><small>Esta chave e o QR Code são demonstrativos; não confirmam um pagamento real.</small></p>
                </div>

                <div class="detalhes-pagamento" id="detalhesCartao">
                    <h3>Dados do cartão</h3>
                    <p>Preencha os campos para continuar. Não use dados reais neste formulário demonstrativo.</p>

                    <div class="campos-cartao">
                        <div class="campo campo-largo">
                            <label for="nomeCartao">Nome impresso no cartão</label>
                            <input type="text"
                                   id="nomeCartao"
                                   name="nome_cartao"
                                   placeholder="Nome como aparece no cartão"
                                   autocomplete="cc-name"
                                   maxlength="80"
                                   data-cartao>
                        </div>

                        <div class="campo campo-largo">
                            <label for="numeroCartao">Número do cartão</label>
                            <input type="text"
                                   id="numeroCartao"
                                   name="numero_cartao"
                                   placeholder="0000 0000 0000 0000"
                                   inputmode="numeric"
                                   autocomplete="off"
                                   maxlength="19"
                                   data-cartao>
                        </div>

                        <div class="campo">
                            <label for="validadeCartao">Validade</label>
                            <input type="text"
                                   id="validadeCartao"
                                   name="validade_cartao"
                                   placeholder="MM/AA"
                                   inputmode="numeric"
                                   autocomplete="off"
                                   maxlength="5"
                                   data-cartao>
                        </div>

                        <div class="campo">
                            <label for="cvvCartao">CVV</label>
                            <input type="password"
                                   id="cvvCartao"
                                   name="cvv_cartao"
                                   placeholder="CVV"
                                   inputmode="numeric"
                                   autocomplete="off"
                                   maxlength="4"
                                   data-cartao>
                        </div>
                    </div>
                </div>

                <div class="detalhes-pagamento" id="detalhesDinheiro">
                    <h3>Pagamento em dinheiro</h3>
                    <p>O pagamento será realizado na entrega do pedido. Tenha o valor da compra disponível.</p>
                </div>

                <a class="voltar"
                   href="/entre_paginas/index.php?controller=loja&amp;action=carrinho">
                    ← Voltar ao carrinho
                </a>
            </section>

            <aside class="painel resumo">
                <h2>Resumo do pedido</h2>

                <div class="lista-itens">
                    <?php if (!empty($itensCarrinho)): ?>
                        <?php foreach ($itensCarrinho as $item): ?>
                            <?php
                            $nomeItem = $item['titulo']
                                ?? $item['nome']
                                ?? $item['livro']
                                ?? $item['nome_livro']
                                ?? 'Livro';

                            $quantidadeItem = (int) (
                                $item['quantidade'] ?? $item['qty'] ?? 1
                            );

                            $precoItem = (float) (
                                $item['preco_venda']
                                ?? $item['preco']
                                ?? $item['preco_unitario']
                                ?? 0
                            );
                            ?>

                            <div class="item">
                                <div class="item-nome">
                                    <?= pagamentoEsc($nomeItem) ?>
                                    <small>Quantidade: <?= $quantidadeItem ?></small>
                                </div>

                                <div class="item-preco">
                                    <?= pagamentoReal($precoItem * $quantidadeItem) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="subtitulo">Nenhum item encontrado no resumo.</p>
                    <?php endif; ?>
                </div>

                <div class="linha"></div>

                <div class="total">
                    <span>Total do pedido</span>
                    <strong><?= pagamentoReal($total) ?></strong>
                </div>

                <button type="submit" class="botao-finalizar" id="finalizarPedido">
                    Confirmar pedido
                </button>

                <div class="seguranca">
                    <span>🔒</span>
                    <span>Ambiente de compra protegido</span>
                </div>
            </aside>
        </div>
    </form>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="forma_pagamento"]');
    const opcoes = document.querySelectorAll('.opcao');

    const detalhes = {
        pix: document.getElementById('detalhesPix'),
        cartao: document.getElementById('detalhesCartao'),
        dinheiro: document.getElementById('detalhesDinheiro')
    };

    const form = document.getElementById('formPagamento');
    const finalizar = document.getElementById('finalizarPedido');
    const copiarPix = document.getElementById('copiarPix');
    const chavePix = document.getElementById('chavePix');

    function atualizarPagamento() {
        const selecionado = document.querySelector(
            'input[name="forma_pagamento"]:checked'
        );

        const forma = selecionado ? selecionado.value : 'pix';

        Object.keys(detalhes).forEach(function (tipo) {
            detalhes[tipo].classList.toggle('visivel', tipo === forma);
        });

        opcoes.forEach(function (opcao) {
            const radio = opcao.querySelector('input[type="radio"]');
            opcao.classList.toggle('selecionada', radio.checked);
        });

        document.querySelectorAll('[data-cartao]').forEach(function (campo) {
            campo.required = forma === 'cartao';
        });
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', atualizarPagamento);
    });

    atualizarPagamento();

    document.getElementById('numeroCartao').addEventListener('input', function () {
        let valor = this.value.replace(/\D/g, '').slice(0, 16);
        this.value = valor.replace(/(\d{4})(?=\d)/g, '$1 ');
    });

    document.getElementById('validadeCartao').addEventListener('input', function () {
        let valor = this.value.replace(/\D/g, '').slice(0, 4);

        if (valor.length > 2) {
            valor = valor.slice(0, 2) + '/' + valor.slice(2);
        }

        this.value = valor;
    });

    document.getElementById('cvvCartao').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 4);
    });

    copiarPix.addEventListener('click', async function () {
        const texto = chavePix.textContent.trim();

        try {
            await navigator.clipboard.writeText(texto);
            copiarPix.textContent = 'Chave copiada!';
        } catch (erro) {
            const campoTemporario = document.createElement('textarea');
            campoTemporario.value = texto;
            document.body.appendChild(campoTemporario);
            campoTemporario.select();

            const copiou = document.execCommand('copy');
            campoTemporario.remove();

            copiarPix.textContent = copiou
                ? 'Chave copiada!'
                : 'Copie a chave manualmente';
        }

        setTimeout(function () {
            copiarPix.textContent = 'Copiar chave Pix';
        }, 2200);
    });

    form.addEventListener('submit', function (evento) {
        const selecionado = document.querySelector(
            'input[name="forma_pagamento"]:checked'
        );

        if (selecionado && selecionado.value === 'cartao') {
            const nome = document.getElementById('nomeCartao').value.trim();
            const numero = document.getElementById('numeroCartao').value.replace(/\D/g, '');
            const validade = document.getElementById('validadeCartao').value.trim();
            const cvv = document.getElementById('cvvCartao').value.trim();

            if (
                !nome ||
                numero.length < 13 ||
                !/^\d{2}\/\d{2}$/.test(validade) ||
                !/^\d{3,4}$/.test(cvv)
            ) {
                evento.preventDefault();
                alert('Confira os dados preenchidos do cartão.');
                return;
            }
        }

        finalizar.disabled = true;
        finalizar.textContent = 'Finalizando pedido...';
    });
});
</script>
<?php require_once __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>