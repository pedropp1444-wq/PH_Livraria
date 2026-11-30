<?php
require __DIR__ . '/config/database.php';
$errors = [];
$values = ['titulo'=>'','autor'=>'','categoria'=>'','isbn'=>'','quantidade'=>'0','preco'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) $errors[] = 'Sessão inválida. Atualize a página e tente novamente.';
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    if ($values['titulo'] === '') $errors[] = 'Informe o título.';
    if ($values['autor'] === '') $errors[] = 'Informe o autor.';
    if (!filter_var($values['quantidade'], FILTER_VALIDATE_INT) || (int)$values['quantidade'] < 0) $errors[] = 'Quantidade deve ser um número inteiro igual ou maior que zero.';
    $preco = str_replace(',', '.', $values['preco']);
    if (!is_numeric($preco) || (float)$preco < 0) $errors[] = 'Informe um preço válido.';
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO livros (titulo, autor, categoria, isbn, quantidade, preco) VALUES (:titulo,:autor,:categoria,:isbn,:quantidade,:preco)');
        $stmt->execute([':titulo'=>$values['titulo'],':autor'=>$values['autor'],':categoria'=>$values['categoria'],':isbn'=>$values['isbn'],':quantidade'=>(int)$values['quantidade'],':preco'=>(float)$preco]);
        header('Location: livros.php?msg=cadastrado'); exit;
    }
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cadastrar livro | PH Livraria</title><link rel="stylesheet" href="css/style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-icon">PH</span><span>PH Livraria<small>GESTÃO DO ACERVO</small></span></div><nav><a href="index.php">▦ <span>Dashboard</span></a><a href="livros.php">▤ <span>Acervo de livros</span></a><a class="active" href="cadastrar.php">＋ <span>Cadastrar livro</span></a></nav><div class="side-bottom">Sistema de gerenciamento<br><small>Projeto Full-Stack</small></div></aside><main class="main"><header class="topbar"><div><p class="eyebrow">ACERVO / NOVO REGISTRO</p><h1>Cadastrar livro</h1><p class="muted">Preencha os dados para adicionar um item ao acervo.</p></div><a class="btn secondary" href="livros.php">← Voltar</a></header><section class="panel form-panel">
<?php if($errors): ?><div class="alert error"><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach ?></ul></div><?php endif ?>
<form method="post" id="bookForm" novalidate><input type="hidden" name="csrf_token" value="<?=e($_SESSION['csrf_token'])?>">
<div class="form-grid"><label class="field full"><span>Título *</span><input name="titulo" required maxlength="150" value="<?=e($values['titulo'])?>" placeholder="Ex.: O pequeno príncipe"></label><label class="field"><span>Autor *</span><input name="autor" required maxlength="100" value="<?=e($values['autor'])?>" placeholder="Nome do autor"></label><label class="field"><span>Categoria</span><input name="categoria" maxlength="80" value="<?=e($values['categoria'])?>" placeholder="Ex.: Ficção"></label><label class="field"><span>ISBN</span><input name="isbn" maxlength="20" value="<?=e($values['isbn'])?>" placeholder="Código ISBN"></label><label class="field"><span>Quantidade *</span><input type="number" name="quantidade" min="0" step="1" required value="<?=e($values['quantidade'])?>"></label><label class="field"><span>Preço unitário (R$) *</span><input type="number" name="preco" min="0" step="0.01" required value="<?=e($values['preco'])?>" placeholder="0,00"></label></div><div class="form-actions"><a class="btn secondary" href="livros.php">Cancelar</a><button class="btn primary" type="submit">Salvar livro</button></div></form></section><footer>PH Livraria · Sistema de controle de acervo</footer></main></div><script src="js/script.js"></script></body></html>
