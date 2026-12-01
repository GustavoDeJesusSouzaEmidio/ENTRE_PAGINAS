<?php
$esc = static fn($valor) =>
    htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');

$formas = [
    'pix' => 'Pix',
    'cartao' => 'Cartão',
    'dinheiro' => 'Dinheiro'
];

$formaOriginal = $venda['forma_pagamento'] ?? '';

$formaPagamento = $formas[$formaOriginal]
    ?? 'Venda administrativa';

$status = [
    'aprovado' => 'Aprovado',
    'pendente' => 'Pendente',
    'cancelado' => 'Cancelado',
    'recusado' => 'Recusado'
];

$statusPagamento = $status[$venda['status_pagamento'] ?? '']
    ?? 'Não informado';

$dataVenda = !empty($venda['data'])
    ? date('d/m/Y', strtotime($venda['data']))
    : 'Não informada';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprovante de venda | Entre Páginas</title>
    <link rel="stylesheet"
          href="/entre_paginas/public/assets/css/livros.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f0ed;
            color: #30231f;
            font-family: Arial, Helvetica, sans-serif;
        }

        .comprovante {
            max-width: 850px;
            margin: 35px auto;
            padding: 38px;
            background: #fff;
            border: 1px solid #e5d9d2;
            border-radius: 12px;
            box-shadow: 0 5px 22px #0000000d;
        }

        .cabecalho {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 2px solid #702f25;
        }

        .marca h1 {
            margin: 0 0 7px;
            color: #702f25;
            font-size: 30px;
        }

        .marca p, .identificacao p {
            margin: 5px 0;
            color: #74645e;
            font-size: 13px;
        }

        .identificacao { text-align: right; }

        .identificacao h2 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .numero-venda {
            color: #702f25;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            margin-top: 8px;
            padding: 7px 12px;
            border-radius: 20px;
            background: #e6f4ea;
            color: #216e39;
            font-size: 12px;
            font-weight: bold;
        }

        .secao { margin-top: 28px; }

        .secao h3 {
            margin: 0 0 14px;
            padding-bottom: 9px;
            border-bottom: 1px solid #eadfd9;
            color: #702f25;
            font-size: 16px;
        }

        .dados {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .campo small {
            display: block;
            margin-bottom: 5px;
            color: #84736c;
        }

        .campo strong { overflow-wrap: anywhere; }

        .tabela {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .tabela th, .tabela td {
            padding: 12px 9px;
            border-bottom: 1px solid #eee4de;
            text-align: left;
        }

        .tabela th {
            background: #f7eee8;
            color: #51251e;
            font-size: 12px;
        }

        .tabela .numero {
            text-align: right;
            white-space: nowrap;
        }

        .total {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .total div {
            min-width: 240px;
            padding: 18px;
            background: #f8eee8;
            border-radius: 8px;
            text-align: right;
        }

        .total span {
            display: block;
            margin-bottom: 7px;
            color: #705b52;
            font-size: 13px;
        }

        .total strong {
            color: #702f25;
            font-size: 25px;
        }

        .rodape {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #eadfd9;
            color: #84736c;
            font-size: 12px;
            text-align: center;
        }

        .botoes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .botao {
            display: inline-block;
            padding: 12px 17px;
            border: 0;
            border-radius: 6px;
            background: #702f25;
            color: #fff;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .botao-secundario { background: #50413b; }

        @media (max-width: 600px) {
            .comprovante { margin: 12px; padding: 20px; }
            .cabecalho { flex-direction: column; }
            .identificacao { text-align: left; }
            .dados { grid-template-columns: 1fr; }
            .tabela th, .tabela td {
                padding: 8px 5px;
                font-size: 12px;
            }
        }

        @media print {
            body { background: #fff; }
            .comprovante {
                max-width: none;
                margin: 0;
                padding: 10px;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }
            .botoes { display: none !important; }
            .tabela th { background: #f1f1f1 !important; }
            .status, .total div {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
<main class="comprovante">
    <header class="cabecalho">
        <div class="marca">
            <h1>Entre Páginas</h1>
            <p>Livraria</p>
            <p>Obrigado por comprar conosco.</p>
        </div>

        <div class="identificacao">
            <h2>Comprovante de venda</h2>
            <p>
                Venda nº
                <strong class="numero-venda">
                    <?= (int) $venda['id_venda'] ?>
                </strong>
            </p>
            <p>Data: <?= $esc($dataVenda) ?></p>
            <span class="status"><?= $esc($statusPagamento) ?></span>
        </div>
    </header>

    <section class="secao">
        <h3>Dados da compra</h3>
        <div class="dados">
            <div class="campo">
                <small>Cliente</small>
                <strong><?= $esc($venda['cliente_nome'] ?? 'Cliente') ?></strong>
            </div>
            <div class="campo">
                <small>Forma de pagamento</small>
                <strong><?= $esc($formaPagamento) ?></strong>
            </div>
        </div>
       </section>

    <section class="secao">
        <h3>Endereço de entrega</h3>

        <div class="dados">
            <div class="campo">
                <small>Endereço</small>
                <strong>
                    <?= $esc($enderecoEntrega['endereco'] ?? 'Não informado') ?>,
                    <?= $esc($enderecoEntrega['numero'] ?? 'S/N') ?>
                </strong>
            </div>

            <div class="campo">
                <small>Complemento</small>
                <strong>
                    <?= $esc($enderecoEntrega['complemento'] ?? 'Não informado') ?>
                </strong>
            </div>

            <div class="campo">
                <small>Bairro</small>
                <strong>
                    <?= $esc($enderecoEntrega['bairro'] ?? 'Não informado') ?>
                </strong>
            </div>

            <div class="campo">
                <small>Cidade / Estado</small>
                <strong>
                    <?= $esc($enderecoEntrega['cidade'] ?? 'Não informado') ?>
                    /
                    <?= $esc($enderecoEntrega['uf'] ?? '') ?>
                </strong>
            </div>

            <div class="campo">
                <small>CEP</small>
                <strong>
                    <?= $esc($enderecoEntrega['cep'] ?? 'Não informado') ?>
                </strong>
            </div>
        </div>
    </section>

    <section class="secao">
        <h3>Produtos adquiridos</h3>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th class="numero">Qtd.</th>
                    <th class="numero">Preço unitário</th>
                    <th class="numero">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itensVenda as $item): ?>
                    <tr>
                        <td><?= $esc($item['livro_nome']) ?></td>
                        <td class="numero">
                            <?= (int) $item['quantidade'] ?>
                        </td>
                        <td class="numero">
                            R$ <?= number_format(
                                (float) $item['preco_unitario'],
                                2, ',', '.'
                            ) ?>
                        </td>
                        <td class="numero">
                            R$ <?= number_format(
                                (float) $item['subtotal'],
                                2, ',', '.'
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total">
            <div>
                <span>Total da compra</span>
                <strong>R$ <?= number_format(
                    (float) $venda['valor_total'],
                    2, ',', '.'
                ) ?></strong>
            </div>
        </div>
    </section>

    <footer class="rodape">
        Entre Páginas · Comprovante de venda nº
        <?= (int) $venda['id_venda'] ?>
    </footer>

    <div class="botoes">
        <button class="botao" type="button" onclick="window.print()">
            Imprimir / Salvar como PDF
        </button>

        <a class="botao botao-secundario"
           href="index.php?controller=loja&amp;action=exportarExcel&amp;id=<?= (int) $venda['id_venda'] ?>">
            Exportar para Excel
        </a>

        <a class="botao botao-secundario"
           href="index.php?controller=loja&amp;action=index">
            Voltar à loja
        </a>
    </div>
</main>
</body>
</html>