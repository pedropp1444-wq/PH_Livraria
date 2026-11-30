<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PH Livraria | Gestão de livros</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar"><div class="brand"><span class="brand-icon">▣</span><div><strong>PH Livraria</strong><small>Controle de estoque</small></div></div><span class="top-label">Sistema de gerenciamento</span></header>
<main class="container">
  <section class="intro"><div><p class="eyebrow">PAINEL DE CONTROLE</p><h1>Estoque de livros</h1><p class="subtitle">Gerencie seu catálogo de forma simples e organizada.</p></div><button class="btn primary" id="newBookBtn">＋ Novo livro</button></section>
  <section class="stats-grid" aria-label="Indicadores do estoque">
    <article class="stat-card"><div class="stat-icon purple">▤</div><div><span>Total de títulos</span><strong id="statTitles">0</strong></div></article>
    <article class="stat-card"><div class="stat-icon blue">▣</div><div><span>Unidades em estoque</span><strong id="statUnits">0</strong></div></article>
    <article class="stat-card"><div class="stat-icon green">R$</div><div><span>Valor do estoque</span><strong id="statValue">R$ 0,00</strong></div></article>
  </section>
  <section class="panel"><div class="panel-head"><div><h2>Catálogo</h2><p>Consulte e atualize os livros cadastrados.</p></div><div class="search-wrap"><span>⌕</span><input type="search" id="searchInput" placeholder="Buscar por título, autor ou ISBN..." aria-label="Buscar livros"></div></div>
    <div class="table-wrap"><table><thead><tr><th>Livro</th><th>Autor</th><th>Categoria</th><th>ISBN</th><th>Qtd.</th><th>Preço</th><th>Ações</th></tr></thead><tbody id="booksTable"><tr><td colspan="7" class="empty">Carregando catálogo...</td></tr></tbody></table></div>
    <div class="pagination" id="pagination"></div>
  </section>
</main>
<div class="modal-backdrop" id="modal"><section class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle"><div class="modal-head"><div><p class="eyebrow">CATÁLOGO</p><h2 id="modalTitle">Cadastrar livro</h2></div><button class="icon-btn" id="closeModal" aria-label="Fechar">×</button></div>
<form id="bookForm"><input type="hidden" id="bookId"><div class="form-grid"><label class="full">Título do livro *<input id="titulo" required maxlength="160" placeholder="Digite o título"></label><label>Autor *<input id="autor" required maxlength="120" placeholder="Nome do autor"></label><label>Categoria *<select id="categoria" required><option value="">Selecione</option><option>Romance</option><option>Ficção</option><option>Fantasia</option><option>Suspense</option><option>Biografia</option><option>Acadêmico</option><option>Infantil</option><option>Autoajuda</option><option>Outros</option></select></label><label>ISBN<input id="isbn" maxlength="30" placeholder="ISBN (opcional)"></label><label>Quantidade *<input id="quantidade" type="number" min="0" step="1" required value="0"></label><label>Preço unitário (R$) *<input id="preco" type="number" min="0" step="0.01" required value="0.00"></label></div><p class="form-note">* Campos obrigatórios</p><div class="form-actions"><button type="button" class="btn secondary" id="cancelBtn">Cancelar</button><button type="submit" class="btn primary" id="saveBtn">Salvar livro</button></div></form></section></div>
<div id="toast" class="toast" role="status"></div><script src="js/script.js"></script>
</body></html>
