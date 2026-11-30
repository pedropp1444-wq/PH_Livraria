<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';
$method = $_SERVER['REQUEST_METHOD'];
function resposta($data, $status=200) { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function body() { $raw=file_get_contents('php://input'); $data=json_decode($raw,true); return is_array($data)?$data:[]; }
if ($method === 'GET') {
  if (isset($_GET['id'])) { $one=$pdo->prepare('SELECT * FROM livros WHERE id=?'); $one->execute([(int)$_GET['id']]); $book=$one->fetch(); if(!$book) resposta(['erro'=>'Livro não encontrado.'],404); resposta(['livro'=>$book]); }
  $q=trim($_GET['q'] ?? ''); $page=max(1,(int)($_GET['page'] ?? 1)); $limit=6; $offset=($page-1)*$limit;
  $where=''; $params=[];
  if($q!==''){ $where=' WHERE titulo LIKE :q OR autor LIKE :q OR categoria LIKE :q OR isbn LIKE :q'; $params[':q']='%'.$q.'%'; }
  $count=$pdo->prepare('SELECT COUNT(*) FROM livros'.$where); $count->execute($params); $total=(int)$count->fetchColumn();
  $stmt=$pdo->prepare('SELECT * FROM livros'.$where.' ORDER BY id DESC LIMIT :limit OFFSET :offset');
  foreach($params as $k=>$v) $stmt->bindValue($k,$v);
  $stmt->bindValue(':limit',$limit,PDO::PARAM_INT); $stmt->bindValue(':offset',$offset,PDO::PARAM_INT); $stmt->execute();
  $stats=$pdo->query('SELECT COUNT(*) total_livros, COALESCE(SUM(quantidade),0) unidades, COALESCE(SUM(quantidade*preco),0) valor_estoque FROM livros')->fetch();
  resposta(['livros'=>$stmt->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>max(1,(int)ceil($total/$limit)),'stats'=>$stats]);
}
if ($method !== 'POST') resposta(['erro'=>'Método não permitido'],405);
$data=body(); $action=$data['action'] ?? '';
if($action==='create' || $action==='update') {
  $titulo=trim($data['titulo']??''); $autor=trim($data['autor']??''); $categoria=trim($data['categoria']??'');
  $isbn=trim($data['isbn']??''); $quantidade=filter_var($data['quantidade']??null,FILTER_VALIDATE_INT); $preco=filter_var($data['preco']??null,FILTER_VALIDATE_FLOAT);
  if($titulo===''||$autor===''||$categoria===''||$quantidade===false||$quantidade===null||$quantidade<0||$preco===false||$preco===null||$preco<0) resposta(['erro'=>'Preencha corretamente os campos obrigatórios.'],422);
  if($action==='create') {
    $stmt=$pdo->prepare('INSERT INTO livros(titulo,autor,categoria,isbn,quantidade,preco) VALUES(?,?,?,?,?,?)');
    $stmt->execute([$titulo,$autor,$categoria,$isbn,$quantidade,$preco]); resposta(['mensagem'=>'Livro cadastrado com sucesso!','id'=>$pdo->lastInsertId()],201);
  } else {
    $id=(int)($data['id']??0); if($id<1) resposta(['erro'=>'ID inválido.'],422);
    $stmt=$pdo->prepare('UPDATE livros SET titulo=?,autor=?,categoria=?,isbn=?,quantidade=?,preco=?,updated_at=CURRENT_TIMESTAMP WHERE id=?');
    $stmt->execute([$titulo,$autor,$categoria,$isbn,$quantidade,$preco,$id]); resposta(['mensagem'=>'Livro atualizado com sucesso!']);
  }
}
if($action==='delete') { $id=(int)($data['id']??0); if($id<1) resposta(['erro'=>'ID inválido.'],422); $stmt=$pdo->prepare('DELETE FROM livros WHERE id=?');$stmt->execute([$id]);resposta(['mensagem'=>'Livro excluído.']); }
resposta(['erro'=>'Ação desconhecida.'],400);
