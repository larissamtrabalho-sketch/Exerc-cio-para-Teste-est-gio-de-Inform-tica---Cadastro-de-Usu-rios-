<?php
require 'conexao.php';
 
$id = intval($_GET['id'] ?? 0);
 
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
 
header("Location: index.php?msg=excluido");
exit;
 