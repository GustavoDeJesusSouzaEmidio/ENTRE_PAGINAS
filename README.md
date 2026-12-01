# 📚 Entre Páginas Livraria

Sistema web desenvolvido em **PHP**, utilizando o padrão de arquitetura **MVC (Model-View-Controller)**, para gerenciamento interno e venda online de uma livraria virtual.

O projeto possui duas áreas: a **loja**, onde o cliente navega pelo catálogo, monta o carrinho e finaliza a compra, e o **painel administrativo**, onde a equipe gerencia livros, estoque, fornecedores, vendas e relatórios.

---

## 🌐 Acesse o projeto online

O sistema está hospedado no InfinityFree:

👉 **https://entrepaginas.infinityfree.io/entre_paginas/index.php**

---

## ✨ Funcionalidades

### 🛒 Área do cliente

• Cadastro e login de clientes

• Catálogo de livros com busca por categoria e filtro por gênero (Terror, Romance, Suspense, Fantasia, Estudos e Teologia)

• Página de detalhes do livro

• Carrinho de compras (adicionar, atualizar quantidade e remover itens)

• Checkout com endereço de entrega e preenchimento automático pelo CEP (API ViaCEP)

• Pagamento por Pix, cartão ou dinheiro

• Tela de compra confirmada com resumo do pedido

• Exportação do pedido para planilha compatível com Excel

### 🛠️ Painel administrativo

• Login com acesso por perfil (administrador e cliente)

• Dashboard com total de livros, clientes, pedidos e faturamento do mês, resumo do estoque, vendas dos últimos meses e pedidos recentes

• Cadastro, edição, ativação/desativação e exclusão de livros, com upload de imagem

• Gerenciamento de categorias e gêneros

• Cadastro e gerenciamento de fornecedores (com busca de endereço pelo CEP)

• Entrada de estoque por fornecedor, com custo unitário por item

• Registro de vendas com controle automático de estoque

• Histórico de movimentação de estoque (entradas e saídas)

• Relatórios: livros mais vendidos, fornecedores, entradas recentes e estoque baixo

---

## 🧰 Tecnologias

• PHP

• MVC

• PDO

• MySQL / MariaDB

• HTML

• CSS

• JavaScript

• API ViaCEP

---

## 📂 Estrutura do projeto

```
entre_paginas/
├── config/
│   └── db.php                  # Conexão com o banco (PDO)
├── controllers/
│   ├── AuthController.php      # Login, logout e controle de acesso
│   ├── UsuarioController.php   # Cadastro de clientes
│   ├── HomeController.php
│   ├── LojaController.php      # Catálogo, carrinho, checkout e pagamento
│   ├── LivrosController.php
│   ├── GeneroController.php    # Livros filtrados por gênero
│   ├── CepController.php       # Consulta de CEP (ViaCEP)
│   ├── DashboardController.php
│   ├── ProdutoController.php   # CRUD de livros
│   ├── CategoriaController.php
│   ├── FornecedorController.php
│   ├── EntradaController.php   # Entrada de estoque
│   ├── VendaController.php
│   └── RelatorioController.php
├── models/
│   ├── Usuario.php
│   ├── Produto.php
│   ├── Categoria.php
│   ├── Fornecedor.php
│   ├── entrada.php
│   ├── venda.php
│   ├── dashboard.php
│   └── relatorio.php
├── public/
│   ├── assets/                 # CSS, ícones, logos e imagens dos livros
│   └── uploads/produtos/       # Imagens enviadas pelo painel
├── views/
│   ├── layouts/                # header e footer
│   ├── inicio.php
│   ├── login.php
│   ├── cadastro.php
│   ├── livros.php
│   ├── livrosFiltro.php
│   ├── detalheLivro.php
│   ├── carrinho.php
│   ├── checkout.php
│   ├── pagamento.php
│   ├── compraConfirmada.php
│   ├── dashboard.php
│   ├── produtos.php
│   ├── categorias.php
│   ├── fornecedores.php
│   ├── entradas.php
│   ├── vendas.php
│   └── relatorio.php
├── index.php                   # Roteador (?controller=...&action=...)
└── entre_paginas.sql           # Script do banco de dados
```

---

## 🗄️ Banco de dados

O arquivo `entre_paginas.sql` cria todas as tabelas e já traz dados de exemplo:

`usuario`, `cliente`, `cliente_acesso`, `categoria`, `genero`, `produto`, `livro`, `variacao`, `estoque`, `movimento_estoque`, `fornecedor`, `entrada`, `item_entrada`, `venda`, `item_venda` e `nota_fiscal_venda`.

---

## 🚀 Como executar

1. Clone este repositório:
   ```bash
   git clone https://github.com/GustavoDeJesusSouzaEmidio/ENTRE_PAGINAS
   ```
2. Coloque a pasta do projeto em `htdocs` (XAMPP).
3. Inicie o **Apache** e o **MySQL**.
4. Crie um banco chamado `entre_paginas` no phpMyAdmin e importe o arquivo `entre_paginas.sql`.
5. Abra `config/db.php` e ajuste as credenciais para o seu ambiente local. Exemplo para o XAMPP:

   $host = "localhost";
   $db   = "entre_paginas";
   $user = "root";
   $pass = "";
  
6. Acesse no navegador: https://entrepaginas.infinityfree.io/entre_paginas/index.php

---

## 🔐 Perfis de acesso

| Perfil | O que pode fazer |
|--------|------------------|
| **cliente** | Navegar pelo catálogo, montar o carrinho, comprar e acompanhar o pedido |
| **admin** | Acessar o painel administrativo: dashboard, livros, categorias, fornecedores, entradas de estoque, vendas e relatórios |

---

## 📄 Licença

Projeto desenvolvido para fins acadêmicos.
