<?php
$checkout = $_SESSION['checkout'] ?? [];
$nomeCliente = $_SESSION['nome'] ?? 'Cliente';

function escaparCheckout($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra - Entre Páginas</title>

    <link rel="stylesheet" href="/entre_paginas/public/assets/css/livros.css">
    <link rel="stylesheet" href="/entre_paginas/public/assets/css/cliente-layout.css">

    <style>
        .checkout-container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 24px;
            color: #62241b;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .checkout-card,
        .checkout-resumo {
            background: #fff8f2;
            border: 1px solid #e8cbbb;
            border-radius: 12px;
            padding: 24px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .checkout-campo {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .checkout-campo.full {
            grid-column: 1 / -1;
        }

        .checkout-campo input {
            box-sizing: border-box;
            width: 100%;
            padding: 11px;
            border: 1px solid #cdb4a7;
            border-radius: 7px;
            font-size: 1rem;
        }

        .checkout-resumo ul {
            padding-left: 20px;
        }

        .checkout-resumo li {
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e8cbbb;
        }

        .checkout-total {
            font-size: 1.25rem;
            font-weight: bold;
            margin-top: 20px;
        }

        .checkout-acoes {
            margin-top: 22px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .checkout-acoes .botao {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            background: #62241b;
            color: #ffffff;
            text-decoration: none;
            font-family: inherit;
            font-size: inherit;
            cursor: pointer;
            margin: 5px 5px 5px 0;
            text-align: center;
            transition: background 0.2s ease;
        }

        .checkout-acoes .botao:hover {
            background: #8a2c22;
        }

        .checkout-acoes .botao:focus-visible {
            outline: 2px solid #8a2c22;
            outline-offset: 3px;
        }

        #cep-status {
            margin-top: 4px;
        }

        @media (max-width: 750px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .checkout-campo.full {
                grid-column: auto;
            }

            .checkout-container {
                padding: 14px;
            }

            .checkout-card,
            .checkout-resumo {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/layouts/header.php'; ?>

<main class="checkout-container">

    <h1>Finalizar compra</h1>

    <p>Confira seus dados e informe o endereço de entrega.</p>

    <div class="checkout-layout">

        <section class="checkout-card">

            <h2>Dados do cliente</h2>

            <p>
                <strong>Nome:</strong>
                <?= escaparCheckout($nomeCliente) ?>
            </p>

            <h2>Endereço de entrega</h2>

            <form
                method="POST"
                action="index.php?controller=loja&action=salvarCheckout"
            >

                <div class="checkout-grid">

                    <div class="checkout-campo">
                        <label for="cep">CEP *</label>

                        <input
                            type="text"
                            id="cep"
                            name="cep"
                            maxlength="9"
                            placeholder="00000-000"
                            autocomplete="postal-code"
                            required
                            value="<?= escaparCheckout($checkout['cep'] ?? '') ?>"
                        >

                        <small id="cep-status" aria-live="polite"></small>
                    </div>

                    <div class="checkout-campo full">
                        <label for="endereco">Rua / Logradouro *</label>

                        <input
                            type="text"
                            id="endereco"
                            name="endereco"
                            maxlength="200"
                            autocomplete="street-address"
                            required
                            value="<?= escaparCheckout($checkout['endereco'] ?? '') ?>"
                        >
                    </div>

                    <div class="checkout-campo">
                        <label for="numero">Número *</label>

                        <input
                            type="text"
                            id="numero"
                            name="numero"
                            maxlength="15"
                            required
                            value="<?= escaparCheckout($checkout['numero'] ?? '') ?>"
                        >
                    </div>

                    <div class="checkout-campo">
                        <label for="complemento">Complemento</label>

                        <input
                            type="text"
                            id="complemento"
                            name="complemento"
                            maxlength="100"
                            value="<?= escaparCheckout($checkout['complemento'] ?? '') ?>"
                        >
                    </div>

                    <div class="checkout-campo">
                        <label for="bairro">Bairro *</label>

                        <input
                            type="text"
                            id="bairro"
                            name="bairro"
                            maxlength="100"
                            required
                            value="<?= escaparCheckout($checkout['bairro'] ?? '') ?>"
                        >
                    </div>

                    <div class="checkout-campo">
                        <label for="cidade">Cidade *</label>

                        <input
                            type="text"
                            id="cidade"
                            name="cidade"
                            maxlength="100"
                            required
                            value="<?= escaparCheckout($checkout['cidade'] ?? '') ?>"
                        >
                    </div>

                    <div class="checkout-campo">
                        <label for="uf">Estado (UF) *</label>

                        <input
                            type="text"
                            id="uf"
                            name="uf"
                            maxlength="2"
                            pattern="[A-Za-z]{2}"
                            placeholder="RJ"
                            required
                            value="<?= escaparCheckout($checkout['uf'] ?? '') ?>"
                        >
                    </div>

                </div>

                <div class="checkout-acoes">

                    <button class="botao" type="submit">
                        Continuar para pagamento
                    </button>

                    <a
                        class="botao"
                        href="index.php?controller=loja&action=carrinho"
                    >
                        Voltar ao carrinho
                    </a>

                </div>

            </form>

        </section>

        <aside class="checkout-resumo">

            <h2>Resumo do pedido</h2>

            <ul>
                <?php foreach ($itensCarrinho as $item): ?>

                    <li>
                        <strong>
                            <?= (int) $item['quantidade_carrinho'] ?>
                            ×
                            <?= escaparCheckout($item['nome']) ?>
                        </strong>

                        <p>
                            R$
                            <?= number_format(
                                (float) $item['subtotal'],
                                2,
                                ',',
                                '.'
                            ) ?>
                        </p>
                    </li>

                <?php endforeach; ?>
            </ul>

            <p class="checkout-total">
                Total:
                R$ <?= number_format((float) $total, 2, ',', '.') ?>
            </p>

        </aside>

    </div>

</main>

<script>
(function () {
    const cep = document.getElementById('cep');
    const endereco = document.getElementById('endereco');
    const bairro = document.getElementById('bairro');
    const cidade = document.getElementById('cidade');
    const uf = document.getElementById('uf');
    const status = document.getElementById('cep-status');

    let consultaAtual = 0;

    cep.addEventListener('input', function () {
        const numeros = cep.value.replace(/\D/g, '').slice(0, 8);

        cep.value = numeros.length > 5
            ? numeros.slice(0, 5) + '-' + numeros.slice(5)
            : numeros;

        consultaAtual++;
        status.textContent = '';
    });

    cep.addEventListener('blur', async function () {
        const numeros = cep.value.replace(/\D/g, '');

        if (numeros.length !== 8) {
            if (numeros.length > 0) {
                status.textContent = 'Digite um CEP com 8 números.';
            }
            return;
        }

        const minhaConsulta = ++consultaAtual;

        status.textContent = 'Consultando CEP...';

        try {
            const resposta = await fetch(
                'https://viacep.com.br/ws/' +
                numeros +
                '/json/'
            );

            if (!resposta.ok) {
                throw new Error('Falha na consulta');
            }

            const dados = await resposta.json();

            if (minhaConsulta !== consultaAtual) {
                return;
            }

            if (dados.erro) {
                status.textContent = 'CEP não encontrado.';
                return;
            }

            endereco.value = dados.logradouro || '';
            bairro.value = dados.bairro || '';
            cidade.value = dados.localidade || '';
            uf.value = (dados.uf || '').toUpperCase();

            status.textContent =
                'Endereço encontrado! Confira os dados.';
        } catch (erro) {
            if (minhaConsulta === consultaAtual) {
                status.textContent =
                    'Não foi possível consultar. Preencha manualmente.';
            }
        }
    });

    uf.addEventListener('input', function () {
        uf.value = uf.value.toUpperCase();
    });
})();
</script>
<?php require_once __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>