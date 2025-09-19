<?php
require 'conn.php';
require 'authenticate.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];

if (!empty($_FILES['imagem']['name'])) {
    $imagemNome = time() . '_' . basename($_FILES['imagem']['name']);
    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $imagemNome);
    $sql = "UPDATE roupas SET nome=?, descricao=?, preco=?, imagem=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsi", $nome, $descricao, $preco, $imagemNome, $id);
} else {
    $sql = "UPDATE roupas SET nome=?, descricao=?, preco=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdi", $nome, $descricao, $preco, $id);
}

if ($stmt->execute()) {
    header("Location: admin.php");
    exit;
} else {
    echo "Erro ao atualizar: " . $conn->error;
}
