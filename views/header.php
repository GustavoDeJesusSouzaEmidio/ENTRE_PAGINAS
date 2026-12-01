<?php
$nomeCliente = $_SESSION['nome'] ?? 'Cliente';
$perfil = $_SESSION['perfil'] ?? 'cliente';

// Soma as quantidades de todos os livros no carrinho.
$totalItensCarrinho = array_sum(array_map('intval', $_SESSION['carrinho'] ?? []));
?>

<header class="cliente-header">
    <a
        class="cliente-logo"
        href="/entre_paginas/index.php?controller=loja&action=index"
    >
        <img
            src="/entre_paginas/public/assets/logo22.png"
            alt="Entre Páginas"
        >
    </a>

    <div class="cliente-nav">
        <a href="/entre_paginas/index.php?controller=loja&action=index">
            Início
        </a>

        <a
            class="cliente-link-carrinho"
            href="/entre_paginas/index.php?controller=loja&action=carrinho"
        >
            <img
                src="/entre_paginas/public/assets/carrinho.png"
                alt=""
            >
            Carrinho
            <?php if ($totalItensCarrinho > 0): ?>
                <span class="cliente-contador-carrinho">(<?= $totalItensCarrinho ?>)</span>
            <?php endif; ?>
        </a>

        <span class="cliente-bem-vindo">
            Olá, <?= htmlspecialchars((string) $nomeCliente, ENT_QUOTES, 'UTF-8') ?>!
        </span>

        <?php if ($perfil === 'admin'): ?>
            <a
                href="/entre_paginas/index.php?controller=dashboard&action=index"
                class="cliente-dashboard"
            >
                Painel administrativo
            </a>
        <?php endif; ?>

        <a
            class="cliente-sair"
            href="/entre_paginas/index.php?controller=auth&action=logout"
        >
            Sair
        </a>
    </div>
</header>