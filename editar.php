<?php
require __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: livros.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM livros WHERE id = ?'); $stmt->execute([$id]); $livro = $stmt->fetch();
if (!$livro) { http_response_code(404); exit('Livro não encontrado.'); }
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if(!csrfValid()) $errors[]='Sessão inválida. Atualize a página.';
    foreach(['titulo','autor','categoria','isbn'] as $key) $livro[$key]=trim((string)($_POST[$key]??''));
    $livro['quantidade']=(string)($_POST['quantidade']??'');
    $livro['preco']=(string)($_POST['preco']??'');
    if($livro['titulo']==='') $errors[]='Informe o título.';
    if($livro['autor']==='') $errors[]='Informe o autor.';
    if(!filter_var($livro['quantidade'],FILTER_VALIDATE_INT)|| (int)$livro['quantidade']<0) $errors[]='Quantidade inválida.';
    $preco=str_replace(',','.',$livro['preco']);
    if(!is_numeric($preco)||(float)$preco<0) $errors[]='Preço inválido.';
    if(!$errors){
        $upd=$pdo->prepare('UPDATE livros SET titulo=:titulo, autor=:autor, categoria=:categoria, isbn=:isbn, quantidade=:quantidade, preco=:preco WHERE id=:id');
        $upd->execute([':titulo'=>$livro['titulo'],':autor'=>$livro['autor'],':categoria'=>$livro['categoria'],':isbn'=>$livro['isbn'],':quantidade'=>(int)$livro['quantidade'],':preco'=>(float)$preco,':id'=>$id]);
        header('Location: livros.php?msg=editado'); exit;
    }
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Editar livro | PH Livraria</title><link rel="stylesheet" href="css/style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-icon">PH</span><span>PH Livraria<small>GESTÃO DO ACERVO</small></span></div><nav><a href="index.php">▦ <span>Dashboard</span></a><a class="active" href="livros.php">▤ <span>Acervo de livros</span></a><a href="cadastrar.php">＋ <span>Cadastrar livro</span></a></nav><div class="side-bottom">Sistema de gerenciamento<br><small>Projeto Full-Stack</small></div></aside><main class="main"><header class="topbar"><div><p class="eyebrow">ACERVO / EDITAR REGISTRO</p><h1>Editar livro</h1><p class="muted">Atualize as informações do livro selecionado.</p></div><a class="btn secondary" href="livros.php">← Voltar</a></header><section class="panel form-panel"><?php if($errors): ?><div class="alert error"><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach ?></ul></div><?php endif ?><form method="post" id="bookForm" novalidate><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>"><div class="form-grid"><label class="field full"><span>Título *</span><input name="titulo" required maxlength="150" value="<?=e((string)$livro['titulo'])?>"></label><label class="field"><span>Autor *</span><input name="autor" required maxlength="100" value="<?=e((string)$livro['autor'])?>"></label><label class="field"><span>Categoria</span><input name="categoria" maxlength="80" value="<?=e((string)$livro['categoria'])?>"></label><label class="field"><span>ISBN</span><input name="isbn" maxlength="20" value="<?=e((string)$livro['isbn'])?>"></label><label class="field"><span>Quantidade *</span><input type="number" name="quantidade" min="0" step="1" required value="<?=e((string)$livro['quantidade'])?>"></label><label class="field"><span>Preço unitário (R$) *</span><input type="number" name="preco" min="0" step="0.01" required value="<?=e((string)$livro['preco'])?>"></label></div><div class="form-actions"><a class="btn secondary" href="livros.php">Cancelar</a><button class="btn primary" type="submit">Salvar alterações</button></div></form></section><footer>PH Livraria · Sistema de controle de acervo</footer></main></div><script src="js/script.js"></script></body></html>
