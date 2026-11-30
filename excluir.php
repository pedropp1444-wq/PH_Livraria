<?php
require __DIR__ . '/config/database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrfValid()){http_response_code(403);exit('Solicitação inválida.');}
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){$stmt=$pdo->prepare('DELETE FROM livros WHERE id = ?');$stmt->execute([$id]);}
header('Location: livros.php?msg=excluido');exit;
