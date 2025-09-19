<?php
require 'conn.php';
require 'authenticate.php';

$result = $conn->query("SELECT * FROM roupas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">  

<head>
  <link rel="stylesheet" href="crud.css">
  <meta charset="UTF-8">
  <title>Loja de Roupas Masculinas</title>
  <link rel="stylesheet" href="index.css">
  <link rel="icon" type="image/png" href="favicon.png">
</head>

<body>
  <!-- Navbar -->
  <header class="navbar">
    <h1 class="logo">Gentleman Style</h1>
    <nav>
      <ul>
        <li><a href="index.php">Início</a></li>
        <li><a href="#">Coleções</a></li>
        <li><a href="#">Promoções</a></li>
        <li><a href="logout.php">Sair</a></li>
      </ul>
    </nav>
  </header>

  <div class="imagem-centralizada">
    <img src="banner2.png" alt="Descrição da imagem">
  </div>

  <!-- Banner -->
  <section class="banner">
    <h2>Estilo que combina com você</h2>
    <p>As melhores roupas masculinas com preço justo e qualidade</p>
    <a href="#produtos" class="btn-banner">Ver Coleção</a>
  </section>

  <!-- Formulário CRUD -->
  <section class="produtos">
    <form action="save.php" method="post" enctype="multipart/form-data" class="form-crud">
      <h2>Adicionar Roupa</h2>
      <input type="text" name="nome" placeholder="Nome" required>
      <input type="text" name="descricao" placeholder="Descrição">
      <input type="number" step="0.01" name="preco" placeholder="Preço (R$)" required>
      <button type="submit">Salvar</button>
    </form>

  </section>

  <!-- Produtos -->
  <main class="produtos" id="produtos">
    <h2>Nossos Produtos</h2>
    <div class="grid-produtos">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card-produto">
          <h3><?= htmlspecialchars($row['nome']) ?></h3>
          <p class="descricao"><?= htmlspecialchars($row['descricao']) ?></p>
          <p class="preco">R$ <?= number_format($row['preco'], 1, ",", ".") ?></p>

          <!-- Botões de Ação -->
          <div style="margin-top:10px; display:flex; gap:10px; justify-content:center;">
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏ Editar</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Excluir roupa?')">🗑 Excluir</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </main>

  <!-- Rodapé -->
  <footer>
    <p>&copy; <?= date('Y') ?> Gentleman Style - Todos os direitos reservados</p>
  </footer>
</body>

</html>