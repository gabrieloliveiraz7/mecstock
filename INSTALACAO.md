# MecStock — Entrega final (última sprint)

Sistema de controle de estoque da **Comercial EstoqueSimples**.

## Requisitos
- XAMPP (Apache + MySQL + PHP 7.4+)
- Navegador atualizado

## Instalação

1. Inicie **Apache** e **MySQL** no XAMPP
2. Abra o phpMyAdmin: `http://localhost/phpmyadmin`
3. Importe o arquivo `sql/mecstock.sql` (cria o banco `mecstock` e os dados iniciais)
4. Copie a pasta do projeto para `C:\xampp\htdocs\mecstock`
5. Acesse `http://localhost/mecstock`

### Se o banco já existir (atualização da 3ª sprint)
Execute também `sql/migracao_sprint3.sql` no phpMyAdmin. Esse script:
- adiciona o status **esgotado** nos produtos
- recalcula o status com base na quantidade
- cria a tabela `mensagens_contato` (formulário de contato)

### Conexão com o banco
Arquivo `config/database.php` (padrão XAMPP):
- Host: `localhost`
- Banco: `mecstock`
- Usuário: `root`
- Senha: vazia

## Logins de acesso

| E-mail | Senha | Cargo |
|--------|-------|-------|
| marcos@estoquesimples.com.br | admin123 | Proprietário |
| ana@estoquesimples.com.br | ana123 | Gerente de Estoque |
| carlos@estoquesimples.com.br | carlos123 | Estoquista |

> Senhas são armazenadas com `password_hash` (bcrypt).

## Funcionalidades da entrega

- Login autenticado com sessão
- Dashboard com indicadores e últimas movimentações
- Estoque com entrada/saída e histórico
- Status de estoque: **normal**, **baixo** e **esgotado**
- Cadastro, edição e inativação de produtos
- Fornecedores (cadastrar, editar, remover)
- Relatórios de reposição + exportação CSV + impressão
- Usuários: cadastro, **edição** e remoção (Proprietário)
- Formulário de contato com gravação no banco
- Perfil com troca de senha
- Tema claro/escuro com logotipo legível
- Permissões por cargo

## Estrutura principal

```
mecstock/
├── config/database.php
├── sql/mecstock.sql
├── includes/ (auth, helpers)
├── dashboard.php, estoque.php, produtos.php...
└── INSTALACAO.md
```

## Observação
O arquivo `config/dados.php` é legado (arrays simulados) e **não é mais usado** pelo sistema.
