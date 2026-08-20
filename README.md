# Codigo_ERRO

## Projeto

Este projeto é um CRUD em PHP para cadastro, listagem, edição e exclusão de usuários em um banco MySQL.

## Estrutura

- [index.php](index.php): página principal com formulário e listagem dos usuários
- [infra/conexao.php](infra/conexao.php): conexão com o banco
- [public/cadastrar.php](public/cadastrar.php): cadastro de usuários
- [public/editar.php](public/editar.php): formulário de edição
- [public/atualizar.php](public/atualizar.php): atualização dos dados
- [public/excluir.php](public/excluir.php): exclusão de usuários
- [database/db.sql](database/db.sql): script SQL da estrutura do banco

## Alterações realizadas

- Criação do banco `crud_aula`.
- Criação da tabela `usuarios` com os campos `id`, `nome` e `email`.
- Implementação da conexão com MySQL.
- Criação do formulário de cadastro e da listagem de usuários.
- Criação dos fluxos de edição e exclusão.
- Ajuste dos links para os arquivos corretos dentro da pasta [public](public).
- Correção do uso de variáveis no formulário de edição.
- Ajuste do redirecionamento após cadastro, atualização e exclusão.

## Observação

O projeto foi organizado com o padrão básico de CRUD em PHP usando prepared statements para maior segurança na interação com o banco.
