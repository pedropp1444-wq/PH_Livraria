PH LIVRARIA — Sistema de Gerenciamento de Acervo
==============================================

Tecnologias: HTML5, CSS3, JavaScript, PHP, SQLite e PDO.

REQUISITOS
- PHP 8+ instalado
- Extensões PDO e PDO_SQLite habilitadas

EXECUTAR
1. Abra a pasta PH Livraria no VS Code.
2. Abra Terminal > Novo Terminal.
3. Execute: php -S localhost:8000
4. Acesse: http://localhost:8000

O banco será criado automaticamente em banco/livraria.sqlite ao abrir o sistema.

MÓDULOS
- Dashboard (index.php)
- Cadastro (cadastrar.php)
- Listagem com paginação e busca dinâmica (livros.php)
- Edição (editar.php)
- Exclusão (excluir.php)
- API de pesquisa (api/buscar.php)

OBSERVAÇÃO
O SQLite é um banco de dados relacional. Para este projeto acadêmico, ele foi escolhido para facilitar a execução local sem XAMPP. Caso a disciplina exija MySQL especificamente, a conexão poderá ser adaptada.
