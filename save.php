<?php
require 'conn.php';
require 'authenticate.php';

// Dados do formulário
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];

// Nome da imagem
$imagem = null;
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $nome_arquivo = uniqid() . "." . strtolower($ext); // gera nome único
    $destino = "uploads/" . $nome_arquivo;

    // Move o arquivo para a pasta uploads
    if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
        $imagem = $nome_arquivo;
    }
}

// Insere no banco
$stmt = $conn->prepare("INSERT INTO roupas (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssds", $nome, $descricao, $preco, $imagem);
$stmt->execute();

header("Location: admin.php");
exit;
