<?php
require 'conn.php';
require 'authenticate.php';

$sql = "SELECT * FROM roupas ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Erro na query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Loja</title>
    <link rel="stylesheet" href="index.css">
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #000000, #000544);
            color: #000;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #0a1f44;
        }

        h2 {
            margin: 20px 0 10px;
            color: #0a1f44;
        }

        a.logout {
            display: block;
            text-align: right;
            margin-bottom: 10px;
            font-weight: bold;
            color: #c0392b;
            text-decoration: none;
        }

        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
            margin-bottom: 30px;
        }

        form input,
        form button {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        form button {
            background: #0a1f44;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }

        form button:hover {
            background: #06203b;
        }

        /* Grid de roupas */
        .roupas-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
        }

        .roupa-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            padding: 18px;
            text-align: center;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .roupa-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .roupa-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .roupa-card h3 {
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
            color: #0a1f44;
        }

        .roupa-card .descricao {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .roupa-card .preco {
            font-size: 17px;
            font-weight: bold;
            color: #0a1f44;
            margin-bottom: 14px;
        }

        .acoes {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-edit,
        .btn-delete {
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-edit {
            background: #0a1f44;
            color: #fff;
        }

        .btn-edit:hover {
            background: #06203b;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #c0392b;
            color: #fff;
        }

        .btn-delete:hover {
            background: #922b21;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Painel Administrativo</h1>
        <a href="logout.php" class="logout">Sair</a>
        <a href="index.php" class="logout">← Ir para a Loja</a>

        <h2>Adicionar Roupa</h2>
        <form action="save.php" method="post" enctype="multipart/form-data">
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="descricao" placeholder="Descrição">
            <input type="number" step="0.01" name="preco" placeholder="Preço (R$)" required>
            <button type="submit">Salvar</button>
        </form>

        <h2>Lista de Roupas</h2>
        <div class="roupas-container">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="roupa-card">
                    <h3><?= htmlspecialchars($row['nome']) ?></h3>
                    <p class="descricao"><?= htmlspecialchars($row['descricao']) ?></p>
                    <p class="preco">R$ <?= number_format($row['preco'], 2, ",", ".") ?></p>
                    <div class="acoes">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏ Editar</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Excluir roupa?')">🗑 Excluir</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>
