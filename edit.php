<?php
require 'conn.php';
require 'authenticate.php';

$id = $_GET['id'] ?? null;
if (!$id) exit("ID inválido");

$result = $conn->query("SELECT * FROM roupas WHERE id=$id");
$roupa = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Roupa</title>
  <link rel="stylesheet" href="index.css">
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: linear-gradient(135deg, #000000, #001133);
      min-height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.2);
      max-width: 500px;
      width: 100%;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #0a1f44;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, button {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    button {
      background: #0a1f44;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      border: none;
      transition: 0.3s;
    }

    button:hover {
      background: #06203b;
    }

    .preview {
      text-align: center;
      margin-bottom: 10px;
    }

    .preview img {
      width: 150px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .back {
      display: block;
      margin-top: 15px;
      text-align: center;
      color: #c0392b;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Editar Roupa</h1>


    <form method="post" action="update.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $roupa['id'] ?>">
      <input type="text" name="nome" value="<?= htmlspecialchars($roupa['nome']) ?>" required>
      <input type="text" name="descricao" value="<?= htmlspecialchars($roupa['descricao']) ?>">
      <input type="number" step="0.01" name="preco" value="<?= $roupa['preco'] ?>" required>
      <button type="submit">Atualizar</button>
    </form>

    <a href="admin.php" class="back">← Voltar</a>
  </div>
</body>
</html>
