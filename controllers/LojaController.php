<?php

require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Categoria.php';

class LojaController
{
    private function verificarCliente(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=auth&action=form');
            exit;
        }

        if (!in_array($_SESSION['perfil'] ?? '', ['cliente', 'admin'], true)) {
            http_response_code(403);
            die('Acesso negado.');
        }
    }

    /**
     * Confere se o endereço foi preenchido e salvo na sessão.
     */
    private function checkoutValido(): bool
    {
        $dados = $_SESSION['checkout'] ?? [];

        foreach ([
            'cep',
            'endereco',
            'numero',
            'bairro',
            'cidade',
            'uf'
        ] as $campo) {
            if (
                !isset($dados[$campo]) ||
                !is_string($dados[$campo]) ||
                trim($dados[$campo]) === ''
            ) {
                return false;
            }
        }

        if (!preg_match('/^\d{5}-?\d{3}$/', $dados['cep'])) {
            return false;
        }

        if (!preg_match('/^[A-Z]{2}$/', strtoupper(trim($dados['uf'])))) {
            return false;
        }

        return true;
    }

    public function index(): void
    {
        $this->verificarCliente();

        $produtoModel = new Produto();
        $categoriaModel = new Categoria();

        $livros = $produtoModel->listarComCategoria(true);
        $categorias = $categoriaModel->listarAtivas();

        require __DIR__ . '/../views/livros.php';
    }

    public function detalhe(): void
    {
        $this->verificarCliente();

        $id = (int) ($_GET['id'] ?? 0);

        $produtoModel = new Produto();
        $livro = $produtoModel->buscarPorId($id);

        if (!$livro || (int) $livro['ativo'] !== 1) {
            http_response_code(404);
            die('Livro não encontrado ou indisponível.');
        }

        require __DIR__ . '/../views/detalheLivro.php';
    }

    public function adicionar(): void
    {
        $this->verificarCliente();

        $id = (int) ($_POST['id'] ?? 0);
        $quantidade = max(1, (int) ($_POST['quantidade'] ?? 1));

        $produtoModel = new Produto();
        $livro = $produtoModel->buscarPorId($id);

        if (!$livro || (int) $livro['ativo'] !== 1) {
            die('Livro indisponível.');
        }

        $estoque = (int) $livro['estoque'];
        $carrinho = $_SESSION['carrinho'] ?? [];
        $quantidadeAtual = (int) ($carrinho[$id] ?? 0);

        if ($estoque < 1 || $quantidadeAtual + $quantidade > $estoque) {
            die('Quantidade indisponível no estoque.');
        }

        $carrinho[$id] = $quantidadeAtual + $quantidade;
        $_SESSION['carrinho'] = $carrinho;

        header('Location: index.php?controller=loja&action=carrinho');
        exit;
    }

    public function carrinho(): void
    {
        $this->verificarCliente();

        $carrinho = $_SESSION['carrinho'] ?? [];
        $itensCarrinho = [];
        $total = 0;

        $produtoModel = new Produto();

        foreach ($carrinho as $id => $quantidade) {
            $livro = $produtoModel->buscarPorId((int) $id);

            if (!$livro || (int) $livro['ativo'] !== 1) {
                continue;
            }

            $quantidade = (int) $quantidade;
            $preco = (float) $livro['preco'];
            $subtotal = $preco * $quantidade;

            $livro['quantidade_carrinho'] = $quantidade;
            $livro['subtotal'] = $subtotal;

            $itensCarrinho[] = $livro;
            $total += $subtotal;
        }

        require __DIR__ . '/../views/carrinho.php';
    }

    public function atualizar(): void
    {
        $this->verificarCliente();

        $id = (int) ($_POST['id'] ?? 0);
        $quantidade = (int) ($_POST['quantidade'] ?? 0);

        $carrinho = $_SESSION['carrinho'] ?? [];
        $produtoModel = new Produto();
        $livro = $produtoModel->buscarPorId($id);

        if (!$livro || (int) $livro['ativo'] !== 1) {
            unset($carrinho[$id]);
        } elseif ($quantidade <= 0) {
            unset($carrinho[$id]);
        } elseif ($quantidade <= (int) $livro['estoque']) {
            $carrinho[$id] = $quantidade;
        } else {
            die('Quantidade maior que o estoque disponível.');
        }

        $_SESSION['carrinho'] = $carrinho;

        header('Location: index.php?controller=loja&action=carrinho');
        exit;
    }

    public function remover(): void
    {
        $this->verificarCliente();

        $id = (int) ($_POST['id'] ?? 0);
        $carrinho = $_SESSION['carrinho'] ?? [];

        unset($carrinho[$id]);
        $_SESSION['carrinho'] = $carrinho;

        header('Location: index.php?controller=loja&action=carrinho');
        exit;
    }

    /**
     * Exibe o checkout com o resumo do pedido.
     */
    public function checkout(): void
    {
        $this->verificarCliente();

        $carrinho = $_SESSION['carrinho'] ?? [];

        if (empty($carrinho)) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        $produtoModel = new Produto();
        $itensCarrinho = [];
        $total = 0;

        foreach ($carrinho as $id => $quantidade) {
            $livro = $produtoModel->buscarPorId((int) $id);

            if (!$livro || (int) $livro['ativo'] !== 1) {
                continue;
            }

            $quantidade = (int) $quantidade;

            if (
                $quantidade < 1 ||
                $quantidade > (int) $livro['estoque']
            ) {
                die(
                    'Um dos livros está sem estoque suficiente. ' .
                    'Volte ao carrinho.'
                );
            }

            $livro['quantidade_carrinho'] = $quantidade;
            $livro['subtotal'] =
                (float) $livro['preco'] * $quantidade;

            $itensCarrinho[] = $livro;
            $total += $livro['subtotal'];
        }

        if (empty($itensCarrinho)) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        require __DIR__ . '/../views/checkout.php';
    }

    /**
     * Valida e salva o endereço antes de permitir o pagamento.
     */
    public function salvarCheckout(): void
    {
        $this->verificarCliente();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=loja&action=checkout');
            exit;
        }

        if (empty($_SESSION['carrinho'])) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        $campos = [
            'cep',
            'endereco',
            'numero',
            'complemento',
            'bairro',
            'cidade',
            'uf'
        ];

        $dados = [];

        foreach ($campos as $campo) {
            $valor = $_POST[$campo] ?? '';

            if (!is_string($valor)) {
                die('Dados do endereço inválidos.');
            }

            $dados[$campo] = trim($valor);
        }

        $obrigatorios = [
            'cep',
            'endereco',
            'numero',
            'bairro',
            'cidade',
            'uf'
        ];

        foreach ($obrigatorios as $campo) {
            if ($dados[$campo] === '') {
                die('Preencha todos os campos obrigatórios do endereço.');
            }
        }

        if (!preg_match('/^\d{5}-?\d{3}$/', $dados['cep'])) {
            die('Informe um CEP válido.');
        }

        $dados['uf'] = strtoupper($dados['uf']);

        if (!preg_match('/^[A-Z]{2}$/', $dados['uf'])) {
            die('Informe uma sigla de estado válida.');
        }

        $_SESSION['checkout'] = $dados;

        header('Location: index.php?controller=loja&action=pagamento');
        exit;
    }

    /**
     * Exibe a tela de pagamento somente após validar o checkout.
     */
    public function pagamento(): void
    {
        $this->verificarCliente();

        $carrinho = $_SESSION['carrinho'] ?? [];

        if (empty($carrinho)) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        if (!$this->checkoutValido()) {
            header('Location: index.php?controller=loja&action=checkout');
            exit;
        }

        $produtoModel = new Produto();
        $itensCarrinho = [];
        $total = 0;

        foreach ($carrinho as $id => $quantidade) {
            $livro = $produtoModel->buscarPorId((int) $id);

            if (!$livro || (int) $livro['ativo'] !== 1) {
                header('Location: index.php?controller=loja&action=carrinho');
                exit;
            }

            $quantidade = (int) $quantidade;
            $estoque = (int) $livro['estoque'];

            if ($quantidade < 1 || $quantidade > $estoque) {
                die(
                    'Quantidade inválida ou estoque insuficiente. ' .
                    'Volte ao carrinho.'
                );
            }

            $livro['quantidade_carrinho'] = $quantidade;
            $livro['subtotal'] =
                (float) $livro['preco'] * $quantidade;

            $itensCarrinho[] = $livro;
            $total += $livro['subtotal'];
        }

        if (empty($itensCarrinho)) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        require __DIR__ . '/../views/pagamento.php';
    }

    /**
     * Confirma a compra e atualiza o estoque.
     */
    public function confirmarPagamento(): void
    {
        $this->verificarCliente();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=loja&action=pagamento');
            exit;
        }

        if (!$this->checkoutValido()) {
            header('Location: index.php?controller=loja&action=checkout');
            exit;
        }

        $formaPagamento = $_POST['forma_pagamento'] ?? '';
        $formasPermitidas = ['pix', 'cartao', 'dinheiro'];

        if (!in_array($formaPagamento, $formasPermitidas, true)) {
            die('Selecione uma forma de pagamento válida.');
        }

        $carrinho = $_SESSION['carrinho'] ?? [];

        if (empty($carrinho)) {
            header('Location: index.php?controller=loja&action=carrinho');
            exit;
        }

        $conn = Database::getConnection();

        try {
            $conn->beginTransaction();

            // Localiza o cliente associado à conta.
            $stmt = $conn->prepare("
                SELECT c.id
                FROM cliente c
                INNER JOIN usuario u
                    ON LOWER(u.email) = LOWER(c.email)
                WHERE u.id = :usuario_id
                LIMIT 1
            ");

            $stmt->execute([
                ':usuario_id' => (int) $_SESSION['usuario_id']
            ]);

            $clienteId = (int) $stmt->fetchColumn();

            if ($clienteId <= 0) {
                throw new RuntimeException(
                    'Não foi encontrado um cadastro de cliente associado ' .
                    'a esta conta. Confira o e-mail do cadastro.'
                );
            }
            
            // Salva o endereço de entrega no cadastro do cliente.
            $endereco = $_SESSION['checkout'];

            $enderecoCompleto = $endereco['endereco']
                . ', nº ' . $endereco['numero'];

            if (!empty($endereco['complemento'])) {
                $enderecoCompleto .= ', ' . $endereco['complemento'];
            }

            $enderecoCompleto .= ', Bairro: ' . $endereco['bairro']
                . ', ' . $endereco['cidade']
                . '/' . $endereco['uf']
                . ', CEP: ' . $endereco['cep'];

            $stmtEndereco = $conn->prepare("
                UPDATE cliente
                SET endereco = :endereco
                WHERE id = :cliente_id
            ");

            $stmtEndereco->execute([
                ':endereco' => $enderecoCompleto,
                ':cliente_id' => $clienteId
            ]);

            // Confere os produtos e calcula os preços pelo banco.
            $itensCompra = [];
            $valorTotal = 0;

            foreach ($carrinho as $produtoId => $quantidade) {
                $produtoId = (int) $produtoId;
                $quantidade = (int) $quantidade;

                if ($produtoId <= 0 || $quantidade <= 0) {
                    throw new RuntimeException(
                        'Há um item inválido no carrinho.'
                    );
                }

                $stmt = $conn->prepare("
                    SELECT p.id, p.nome, p.ativo, l.preco
                    FROM produto p
                    INNER JOIN livro l ON l.id_livro = p.id
                    WHERE p.id = :id
                    LIMIT 1
                ");

                $stmt->execute([':id' => $produtoId]);
                $produto = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$produto || (int) $produto['ativo'] !== 1) {
                    throw new RuntimeException(
                        'Um dos livros não está mais disponível.'
                    );
                }

                $preco = (float) $produto['preco'];

                $itensCompra[] = [
                    'produto_id' => $produtoId,
                    'nome' => $produto['nome'],
                    'quantidade' => $quantidade,
                    'preco' => $preco
                ];

                $valorTotal += $preco * $quantidade;
            }

            if (empty($itensCompra)) {
                throw new RuntimeException(
                    'Não há itens válidos para comprar.'
                );
            }

            /*
             * Registra a venda como aprovada para a simulação escolar.
             * Nenhum pagamento real é processado.
             */
            $stmt = $conn->prepare("
                INSERT INTO venda
                    (
                        data,
                        valor_total,
                        usuario_id,
                        cliente_id,
                        forma_pagamento,
                        status_pagamento
                    )
                VALUES
                    (
                        :data,
                        :valor_total,
                        :usuario_id,
                        :cliente_id,
                        :forma_pagamento,
                        'aprovado'
                    )
            ");

            $stmt->execute([
                ':data' => date('Y-m-d'),
                ':valor_total' => $valorTotal,
                ':usuario_id' => (int) $_SESSION['usuario_id'],
                ':cliente_id' => $clienteId,
                ':forma_pagamento' => $formaPagamento
            ]);

            $vendaId = (int) $conn->lastInsertId();

            // Distribui a quantidade vendida pelas variações disponíveis.
            foreach ($itensCompra as $item) {
                $quantidadeRestante = $item['quantidade'];

                $stmtVariacoes = $conn->prepare("
                    SELECT v.id_variacao, e.quantidade
                    FROM variacao v
                    INNER JOIN estoque e
                        ON e.variacao_id = v.id_variacao
                    WHERE v.produto_id = :produto_id
                      AND v.ativo = 1
                      AND e.quantidade > 0
                    ORDER BY v.id_variacao
                    FOR UPDATE
                ");

                $stmtVariacoes->execute([
                    ':produto_id' => $item['produto_id']
                ]);

                $variacoes = $stmtVariacoes->fetchAll(PDO::FETCH_ASSOC);

                foreach ($variacoes as $variacao) {
                    if ($quantidadeRestante <= 0) {
                        break;
                    }

                    $disponivel = (int) $variacao['quantidade'];

                    $quantidadeBaixada = min(
                        $disponivel,
                        $quantidadeRestante
                    );

                    $variacaoId = (int) $variacao['id_variacao'];

                    $stmtBaixa = $conn->prepare("
                        UPDATE estoque
                        SET quantidade = quantidade - :quantidade
                        WHERE variacao_id = :variacao_id
                          AND quantidade >= :quantidade
                    ");

                    $stmtBaixa->execute([
                        ':quantidade' => $quantidadeBaixada,
                        ':variacao_id' => $variacaoId
                    ]);

                    if ($stmtBaixa->rowCount() !== 1) {
                        throw new RuntimeException(
                            'Não foi possível atualizar o estoque. ' .
                            'Tente novamente.'
                        );
                    }

                    $stmtItem = $conn->prepare("
                        INSERT INTO item_venda
                            (
                                venda_id,
                                variacao_id,
                                quantidade,
                                preco_unitario
                            )
                        VALUES
                            (
                                :venda_id,
                                :variacao_id,
                                :quantidade,
                                :preco
                            )
                    ");

                    $stmtItem->execute([
                        ':venda_id' => $vendaId,
                        ':variacao_id' => $variacaoId,
                        ':quantidade' => $quantidadeBaixada,
                        ':preco' => $item['preco']
                    ]);

                    $stmtMovimento = $conn->prepare("
                        INSERT INTO movimento_estoque
                            (
                                variacao_id,
                                tipo,
                                quantidade,
                                origem,
                                origem_id,
                                data
                            )
                        VALUES
                            (
                                :variacao_id,
                                'saida',
                                :quantidade,
                                'venda',
                                :origem_id,
                                :data
                            )
                    ");

                    $stmtMovimento->execute([
                        ':variacao_id' => $variacaoId,
                        ':quantidade' => $quantidadeBaixada,
                        ':origem_id' => $vendaId,
                        ':data' => date('Y-m-d')
                    ]);

                    $quantidadeRestante -= $quantidadeBaixada;
                }

                if ($quantidadeRestante > 0) {
                    throw new RuntimeException(
                        'Estoque insuficiente para o livro: ' .
                        $item['nome']
                    );
                }
            }

            $conn->commit();

            $_SESSION['ultima_venda_id'] = $vendaId;
            unset($_SESSION['carrinho']);

            header(
                'Location: index.php?controller=loja&action=compraConfirmada'
            );
            exit;

        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            http_response_code(400);

            die(
                'Não foi possível concluir a compra: ' .
                htmlspecialchars(
                    $e->getMessage(),
                    ENT_QUOTES,
                    'UTF-8'
                )
            );
        }
    }

    /**
     * Exibe os dados da compra confirmada e os itens da nota.
     */
    public function compraConfirmada(): void
    {
        $this->verificarCliente();

        $vendaId = (int) ($_SESSION['ultima_venda_id'] ?? 0);

        if ($vendaId <= 0) {
            header('Location: index.php?controller=loja&action=index');
            exit;
        }

        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            SELECT
                v.id_venda,
                v.data,
                v.valor_total,
                v.forma_pagamento,
                v.status_pagamento,
                c.nome AS cliente_nome
            FROM venda v
            INNER JOIN cliente c ON c.id = v.cliente_id
            WHERE v.id_venda = :venda_id
              AND v.usuario_id = :usuario_id
            LIMIT 1
        ");

        $stmt->execute([
            ':venda_id' => $vendaId,
            ':usuario_id' => (int) $_SESSION['usuario_id']
        ]);

        $venda = $stmt->fetch(PDO::FETCH_ASSOC);
        $enderecoEntrega = $_SESSION['checkout'] ?? [];

        if (!$venda) {
            http_response_code(404);
            die('Compra não encontrada.');
        }

        $stmtItens = $conn->prepare("
            SELECT
                p.nome AS livro_nome,
                iv.quantidade,
                iv.preco_unitario,
                (iv.quantidade * iv.preco_unitario) AS subtotal
            FROM item_venda iv
            INNER JOIN variacao va
                ON va.id_variacao = iv.variacao_id
            INNER JOIN produto p
                ON p.id = va.produto_id
            WHERE iv.venda_id = :venda_id
            ORDER BY p.nome
        ");

        $stmtItens->execute([':venda_id' => $vendaId]);
        $itensVenda = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/compraConfirmada.php';
    }

    /**
     * Exporta os dados da venda para uma planilha compatível com Excel.
     */
    public function exportarExcel(): void
    {
        $this->verificarCliente();

        $vendaId = (int) ($_GET['id'] ?? 0);

        if ($vendaId <= 0) {
            $vendaId = (int) ($_SESSION['ultima_venda_id'] ?? 0);
        }

        if ($vendaId <= 0) {
            header('Location: index.php?controller=loja&action=index');
            exit;
        }

        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            SELECT
                v.id_venda,
                v.data,
                v.valor_total,
                v.forma_pagamento,
                v.status_pagamento,
                c.nome AS cliente_nome
            FROM venda v
            INNER JOIN cliente c ON c.id = v.cliente_id
            WHERE v.id_venda = :venda_id
              AND v.usuario_id = :usuario_id
            LIMIT 1
        ");

        $stmt->execute([
            ':venda_id' => $vendaId,
            ':usuario_id' => (int) $_SESSION['usuario_id']
        ]);

        $venda = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$venda) {
            http_response_code(404);
            die('Venda não encontrada ou sem permissão para exportá-la.');
        }

        $stmtItens = $conn->prepare("
            SELECT
                p.nome AS livro_nome,
                iv.quantidade,
                iv.preco_unitario,
                (iv.quantidade * iv.preco_unitario) AS subtotal
            FROM item_venda iv
            INNER JOIN variacao va
                ON va.id_variacao = iv.variacao_id
            INNER JOIN produto p
                ON p.id = va.produto_id
            WHERE iv.venda_id = :venda_id
            ORDER BY p.nome
        ");

        $stmtItens->execute([':venda_id' => $vendaId]);
        $itensVenda = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

        $formas = [
    'pix' => 'Pix',
    'cartao' => 'Cartão',
    'dinheiro' => 'Dinheiro'
];

$formaOriginal = $venda['forma_pagamento'] ?? '';

$formaPagamento = $formas[$formaOriginal]
    ?? 'Venda administrativa';
        // Impede que dados da página anterior sejam enviados junto ao arquivo.
        if (headers_sent()) {
            die('Não foi possível gerar o arquivo. Recarregue a página.');
        }

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header(
            'Content-Disposition: attachment; filename="venda_' .
            (int) $venda['id_venda'] . '.xls"'
        );
        header('Cache-Control: no-store, no-cache, must-revalidate');

        // BOM para ajudar o Excel a reconhecer os caracteres acentuados.
        echo "\xEF\xBB\xBF";
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <title>Venda demonstrativa</title>
        </head>
        <body>
            <h1>Entre Páginas - Nota de venda demonstrativa</h1>

            <p>Documento para projeto escolar. Não é uma NF-e oficial.</p>

            <table border="1">
                <tr>
                    <th>Número da venda</th>
                    <td><?= (int) $venda['id_venda'] ?></td>
                </tr>
                <tr>
                    <th>Cliente</th>
                    <td><?= htmlspecialchars($venda['cliente_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <tr>
                    <th>Data</th>
                    <td><?= date('d/m/Y', strtotime($venda['data'])) ?></td>
                </tr>
                <tr>
                    <th>Forma de pagamento</th>
                    <td><?= htmlspecialchars($formaPagamento, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>Pagamento simulado e registrado</td>
                </tr>
            </table>

            <br>

            <table border="1">
                <thead>
                    <tr>
                        <th>Livro</th>
                        <th>Quantidade</th>
                        <th>Preço unitário (R$)</th>
                        <th>Subtotal (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itensVenda as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['livro_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $item['quantidade'] ?></td>
                            <td><?= number_format((float) $item['preco_unitario'], 2, ',', '.') ?></td>
                            <td><?= number_format((float) $item['subtotal'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total da venda</th>
                        <th>R$ <?= number_format((float) $venda['valor_total'], 2, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </body>
        </html>
        <?php
        exit;
    }
}