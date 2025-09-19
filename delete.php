<?php
require 'conn.php';
require 'authenticate.php';

$id = $_GET['id'] ?? null;
if (!$id) exit("ID inválido");

$result = $conn->query("SELECT imagem FROM roupas WHERE id=$id");
$roupa = $result->fetch_assoc();

if ($roupa && $roupa['imagem']) {
    @unlink('uploads/' . $roupa['imagem']); // Apaga imagem do servidor
}

$conn->query("DELETE FROM roupas WHERE id=$id");

header("Location: admin.php");
exit;
