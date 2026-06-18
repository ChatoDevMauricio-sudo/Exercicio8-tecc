<?php sesions_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login</title>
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
 
    .login-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.12);
      width: 320px;
    }
 
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
 
    label {
      display: block;
      margin-top: 15px;
      font-size: 14px;
      color: #555;
    }
 
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 9px 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }
 
    input[type="text"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: #007BFF;
    }
 
    .checkbox {
      margin-top: 15px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      color: #555;
    }
 
    input[type="submit"] {
      margin-top: 22px;
      width: 100%;
      padding: 10px;
      background: #007BFF;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s;
    }
 
    input[type="submit"]:hover {
      background: #0056b3;
    }
 
    .msg {
      background: #ffe0e0;
      color: #c0392b;
      border: 1px solid #f5c6cb;
      border-radius: 5px;
      padding: 8px 12px;
      text-align: center;
      margin-bottom: 10px;
      font-size: 14px;
    }
 
    .dica {
      margin-top: 18px;
      font-size: 12px;
      color: #999;
      text-align: center;
    }
  </style>
</head>     



    <body>


    // LOGIN AQUI //

<div class="login-container">
    <h2>Login</h2>
    
    <?php if (isset($_SESSION['erro'])); { ?>
        <div class="msg"><?= $_SESSION['erro']; unset($_SESSION['erro']); ?></div>
    <?php } ?>

    <form action="validar.php"method="post">

    <label>Usuário</label>
    <input type="text" 
    name="usuario" 
    value="<?= htmlspecialchars($_COOKIE['usuario'] ?? ''); ?>"
    required>

    <label>Senha:</label>
    <input type="password"
    name="senha"
    required>

    <div class="checkbox">
        <input type="checkbox" name="lembrar" id="lembrar">
        <?= isset($_COOKIE['usuario']) ? 'checked' : '' ?>
        
        <label for="lembrar">Lembrar-me</label>
        </div>

        <input type ="submit" value="Entrar">
    </form>

    <p class="dica">Dica: usuário "admin" e senha "1234"</strong> / senha <strong>1234</strong></p>
</div>

    </body>
    </html>
