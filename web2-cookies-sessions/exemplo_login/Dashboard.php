<?php
session_start();

// Proteção: redireciona para o login se não houver sessão ativa
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: #f2f2f2;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .dashboard-container {
      background: #fff;
      padding: 35px 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.12);
      width: 420px;
      text-align: center;
    }

    .avatar {
      font-size: 60px;
      margin-bottom: 10px;
    }

    h1 {
      font-size: 22px;
      color: #333;
      margin-bottom: 8px;
    }

    .info-sessao,
    .info-cookie {
      font-size: 14px;
      color: #666;
      margin-top: 12px;
      padding: 10px;
      border-radius: 6px;
    }

    .info-sessao {
      background: #e8f5e9;
      border: 1px solid #c8e6c9;
    }

    .info-cookie {
      background: #fff8e1;
      border: 1px solid #ffe082;
    }

    .info-sessao span,
    .info-cookie span {
      font-weight: bold;
      color: #333;
    }

    .logout-button {
      margin-top: 25px;
      display: inline-block;
      background-color: #dc3545;
      color: white;
      padding: 10px 24px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
      font-weight: bold;
      transition: background 0.2s;
    }

    .logout-button:hover {
      background-color: #a71d2a;
    }
  </style>
</head>
<body>

<div class="dashboard-container">

  <div class="avatar">👤</div>
  <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario']) ?>!</h1>

  <div class="info-sessao">
    Sessão ativa — dados guardados no <span>servidor</span>.
  </div>

  <?php if (isset($_COOKIE['usuario'])): ?>
  <div class="info-cookie">
    Cookie "Lembrar-me" detectado: <span><?= htmlspecialchars($_COOKIE['usuario']) ?></span><br>
    <small>Seu nome de usuário será preenchido automaticamente no próximo acesso.</small>
  </div>
  <?php endif; ?>

  <a class="logout-button" href="sair.php">🚪 Sair</a>

</div>

</body>
</html>