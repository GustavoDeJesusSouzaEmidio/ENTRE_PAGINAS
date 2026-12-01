<?php
if (!function_exists('imagemDetalheLivroUrl')) {
    function imagemDetalheLivroUrl(int $id): string
    {
        $pasta = __DIR__ . '/../public/uploads/produtos/';
        $url = '/entre_paginas/public/uploads/produtos/';

        foreach (['jpg', 'png', 'webp'] as $ext) {
            if (file_exists($pasta . $id . '.' . $ext)) {
                return $url . $id . '.' . $ext;
            }
        }

        return '/entre_paginas/public/assets/img/livro_sem_capa.png';
    }
}

if (!isset($livro) || !$livro) {
    die('Livro não encontrado.');
}

// Atalho para escapar texto com segurança.
$e = fn($valor) => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');

$estoque = (int) $livro['estoque'];

$descricao = trim((string) ($livro['descricao'] ?? ''));
if ($descricao === '') {
    $descricao = 'Conheça este livro do catálogo Entre Páginas.';
}

// Situação do estoque.
if ($estoque <= 0) {
    $situacaoTexto = 'Indisponível';
    $situacaoClasse = 'situacao-indisponivel';
} elseif ($estoque <= 5) {
    $situacaoTexto = 'Últimas unidades';
    $situacaoClasse = 'situacao-poucas';
} else {
    $situacaoTexto = 'Em estoque';
    $situacaoClasse = 'situacao-estoque';
}

// Ficha técnica: linhas sem valor não aparecem.
$ficha = [
    'Autor'              => $livro['autor'] ?? null,
    'Editora'            => $livro['editora'] ?? null,
    'Edição'             => $livro['edicao'] ?? null,
    'Formato'            => $livro['formato'] ?? null,
    'Ano de publicação'  => $livro['ano_publicacao'] ?? null,
    'Páginas'            => $livro['paginas'] ?? null,
    'Idioma'             => $livro['idioma'] ?? null,
    'ISBN'               => $livro['isbn'] ?? null,
    'Categoria'          => $livro['categoria_nome'] ?? null,
    'Gênero'             => $livro['genero_nome'] ?? null,
    'Código do produto'  => '#' . (int) $livro['id'],
];

$ficha = array_filter(
    $ficha,
    fn($valor) => $valor !== null && trim((string) $valor) !== ''
);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $e($livro['nome']) ?> - Entre Páginas</title>

    <link rel="stylesheet" href="/entre_paginas/public/assets/css/livros.css">
    <link rel="stylesheet" href="/entre_paginas/public/assets/css/cliente-layout.css">

    <style>
        .detalhe-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 25px;
            display: flex;
            gap: 35px;
            align-items: flex-start;
            flex-wrap: wrap;
            background: #FFE7D7;
            border-radius: 15px;
        }

        .detalhe-capa {
            width: 230px;
            max-width: 100%;
            height: 330px;
            object-fit: contain;
        }

        .detalhe-info {
            flex: 1;
            min-width: 230px;
        }

        .detalhe-info h1 {
            color: #62241b;
            margin-bottom: 8px;
        }

        .detalhe-autor {
            color: #62241b;
            font-style: italic;
            margin-bottom: 12px;
        }

        .detalhe-etiquetas {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .etiqueta {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            background: #62241b;
            color: #fff;
            font-size: 0.85rem;
        }

        .detalhe-preco {
            font-size: 1.7rem;
            font-weight: bold;
            color: #62241b;
            margin: 15px 0 10px;
        }

        .situacao {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .situacao-estoque {
            background: #d7f0d9;
            color: #1e6b2a;
        }

        .situacao-poucas {
            background: #fff0c2;
            color: #8a5a00;
        }

        .situacao-indisponivel {
            background: #f7d4d0;
            color: #a12418;
        }

        .detalhe-info p {
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .detalhe-info input {
            width: 85px;
            padding: 10px;
            margin: 10px 0;
        }

        .botao-comprar,
        .botao-voltar {
            display: inline-block;
            padding: 12px 18px;
            border: 0;
            border-radius: 8px;
            background: #62241b;
            color: white;
            text-decoration: none;
            cursor: pointer;
            margin: 5px 5px 5px 0;
        }

        .botao-voltar {
            background: #8a2c22;
        }

        .detalhe-secao {
            flex: 1 1 100%;
            border-top: 1px solid #d9b8a5;
            padding-top: 20px;
        }

        .detalhe-secao h2 {
            color: #62241b;
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .detalhe-secao p {
            line-height: 1.7;
            color: #3b1a14;
        }

        .ficha-tecnica {
            width: 100%;
            border-collapse: collapse;
        }

        .ficha-tecnica th,
        .ficha-tecnica td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #ecd2c3;
        }

        .ficha-tecnica th {
            width: 35%;
            color: #62241b;
        }

        .ficha-tecnica tr:last-child th,
        .ficha-tecnica tr:last-child td {
            border-bottom: 0;
        }
    </style>
</head>

<body>

    <?php require __DIR__ . '/layouts/header.php'; ?>

    <main class="detalhe-container">

        <img
            class="detalhe-capa"
            src="<?= $e(imagemDetalheLivroUrl((int) $livro['id'])) ?>"
            alt="Capa de <?= $e($livro['nome']) ?>"
        >

        <div class="detalhe-info">

            <h1><?= $e($livro['nome']) ?></h1>

            <?php if (!empty($livro['autor'])): ?>
                <p class="detalhe-autor">por <?= $e($livro['autor']) ?></p>
            <?php endif; ?>

            <div class="detalhe-etiquetas">
                <?php if (!empty($livro['categoria_nome'])): ?>
                    <span class="etiqueta"><?= $e($livro['categoria_nome']) ?></span>
                <?php endif; ?>

                <?php if (!empty($livro['genero_nome'])): ?>
                    <span class="etiqueta"><?= $e($livro['genero_nome']) ?></span>
                <?php endif; ?>
            </div>

            <p class="detalhe-preco">
                R$ <?= number_format((float) $livro['preco'], 2, ',', '.') ?>
            </p>

            <span class="situacao <?= $situacaoClasse ?>">
                <?= $situacaoTexto ?>
            </span>

            <?php if ($estoque > 0): ?>
                <p>Estoque disponível: <?= $estoque ?></p>

                <form
                    method="POST"
                    action="/entre_paginas/index.php?controller=loja&action=adicionar"
                >
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $livro['id'] ?>"
                    >

                    <label for="quantidade">Quantidade:</label><br>

                    <input
                        id="quantidade"
                        type="number"
                        name="quantidade"
                        min="1"
                        max="<?= $estoque ?>"
                        value="1"
                        required
                    >

                    <br>

                    <button class="botao-comprar" type="submit">
                        Adicionar ao carrinho
                    </button>
                </form>
            <?php else: ?>
                <p>Livro indisponível no momento.</p>
            <?php endif; ?>

            <a
                class="botao-voltar"
                href="/entre_paginas/index.php?controller=loja&action=index"
            >
                Voltar à loja
            </a>

        </div>

        <section class="detalhe-secao">
            <h2>Sobre o livro</h2>
            <p><?= nl2br($e($descricao)) ?></p>
        </section>

        <?php if (!empty($ficha)): ?>
            <section class="detalhe-secao">
                <h2>Ficha técnica</h2>

                <table class="ficha-tecnica">
                    <?php foreach ($ficha as $rotulo => $valor): ?>
                        <tr>
                            <th><?= $e($rotulo) ?></th>
                            <td><?= $e($valor) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </section>
        <?php endif; ?>

    </main>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>