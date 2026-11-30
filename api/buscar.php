<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$q=trim((string)($_GET['titulo']??''));
$stmt=$pdo->prepare('SELECT id,titulo,autor,categoria,isbn,quantidade,preco FROM livros WHERE titulo LIKE :q COLLATE NOCASE ORDER BY titulo LIMIT 100');
$stmt->execute([':q'=>'%'.$q.'%']);
echo json_encode($stmt->fetchAll(),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
