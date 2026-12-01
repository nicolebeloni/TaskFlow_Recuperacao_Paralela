<?php 
require '../config/database.php';

$id = (int)($_POST['id'] ?? 0);

$d = [
    trim($_POST['titulo'] ?? ''),
     trim($_POST['descricao'] ?? ''),
      trim($_POST['responsavel'] ?? ''),
       $_POST['categoria'] ?? 'Geral',
        $_POST['prazo'] ?? date('Y-m-d'),
        $_POST['prioridade'] ?? 'Média',
         $_POST['status'] ?? 'Pendente'];

if ($d[0] === '' || $d[2] === '') {
    header('Location: form.php?erro=1');
    exit;
}

if ($id) {
    $q = $pdo->prepare('UPDATE tarefas SET titulo=?, descricao=?, responsavel=?, categoria=?, prazo=?, prioridade=?, status=? WHERE id=?');
    $q->execute(array_merge($d, [$id]));
} else {
    $q = $pdo->prepare('INSERT INTO tarefas(titulo,descricao,responsavel,categoria,prazo,prioridade,status) VALUES(?,?,?,?,?,?,?)');
    $q->execute($d);
}

header('Location: index.php');
exit;

