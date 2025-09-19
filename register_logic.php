<?php

require 'conn.php';

$usuario = $_POST['usuario'] ?? '';

$senha   = $_POST['senha'] ?? '';

if ($usuario && $senha) {

    // Verificar se o usuário já existe

    $check_sql = "SELECT id FROM usuarios WHERE usuario = ?";

    $stmt = $conn->prepare($check_sql);

    $stmt->bind_param("s", $usuario);

    $stmt->execute();

    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        echo "Este usuário já está cadastrado!";
    } else {

        // Inserir novo usuário

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $insert_sql = "INSERT INTO usuarios (usuario, senha) VALUES (?, ?)";

        $stmt = $conn->prepare($insert_sql);

        $stmt->bind_param("ss", $usuario, $senha_hash);

        if ($stmt->execute()) {

            header("Location: login.php");

            exit;
        } else {

            echo "Erro ao cadastrar: " . $conn->error;
        }
    }

    $stmt->close();
} else {

    echo "Preencha todos os campos!";
}
