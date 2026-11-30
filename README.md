# PH Livraria — Sistema de gerenciamento de livros

Projeto acadêmico demonstrativo desenvolvido com HTML5, CSS3, JavaScript, PHP e banco SQLite (relacional), usando PDO e consultas preparadas.

## Funcionalidades
- Cadastro, edição e exclusão de livros (CRUD)
- Listagem com paginação
- Busca dinâmica por título, autor, categoria ou ISBN (Fetch API)
- Indicadores: total de títulos, unidades e valor estimado do estoque
- Layout responsivo
- Validação de campos no navegador e no servidor
- PDO com prepared statements

## Requisitos para executar
- PHP 8.0+ instalado
- Extensão PDO SQLite habilitada
- VS Code (opcional, para editar)

> Não precisa instalar XAMPP. O PHP é o servidor local usado para interpretar o backend.

## Como executar no VS Code
1. Descompacte a pasta `PH Livraria`.
2. Abra a pasta no VS Code (`Arquivo > Abrir Pasta`).
3. Abra Terminal > Novo Terminal.
4. Confira a instalação: `php -v`.
5. Inicie o servidor dentro da pasta do projeto:
   `php -S localhost:8000`
6. Abra no navegador: http://localhost:8000
7. Cadastre alguns livros, pesquise, edite e exclua para testar.

O banco SQLite é criado automaticamente em `data/ph_livraria.sqlite` quando o projeto é executado. Não apague esse arquivo se quiser preservar os dados.

## Se o comando PHP não funcionar
Instale o PHP para Windows e habilite a extensão `pdo_sqlite` no arquivo `php.ini`. Depois reinicie o terminal do VS Code. O projeto não exige XAMPP.

## Estrutura
- `index.php`: interface principal
- `api/livros.php`: API que recebe operações e entrega JSON
- `config/database.php`: conexão e criação do banco
- `css/style.css`: estilo e responsividade
- `js/script.js`: busca assíncrona, formulários, CRUD e paginação
- `sql/ph_livraria.sql`: script SQL alternativo para MySQL/MariaDB

## Segurança e validação
- SQL parametrizado com PDO para evitar SQL Injection
- Validação dos campos no frontend e backend
- Limites e tipos para quantidade e preço
- Escape de conteúdo renderizado na interface

## GitHub
Crie um repositório público, por exemplo `PH Livraria-ADS`, e envie todos os arquivos do projeto. Não envie dados pessoais ou arquivos de banco com informações reais.
