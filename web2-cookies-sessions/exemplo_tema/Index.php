<?php

//leitura de cookie e tema padrao (claro)

$tema = 'claro';

if (isset($_COOKIE['tema']) && in_array($_COOKIE['tema'], ['claro', 'escuro'])) {
    $tema = $_COOKIE['tema'];

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferência de Temas</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body class="<?= $tema ?>">
 
<div class="container">
 
  <div class="icone"><?= $tema === 'escuro' ? '🌙' : '☀️' ?></div>
  <h1>Tema atual: <strong><?= ucfirst($tema) ?></strong></h1>
  <p>Sua preferência é salva em um <strong>cookie</strong> por 30 dias.</p>
 
  <div class="botoes">
    <a href="set_tema.php?tema=claro"  class="btn btn-claro" <?= $tema === 'claro'  ? 'aria-current="true"' : '' ?>>☀️ Tema Claro</a>
    <a href="set_tema.php?tema=escuro" class="btn btn-escuro" <?= $tema === 'escuro' ? 'aria-current="true"' : '' ?>>🌙 Tema Escuro</a>
  </div>
 
  <div class="info-cookie">
    <?php if (isset($_COOKIE['tema'])): ?>
      Cookie <code>tema</code> salvo: <strong><?= htmlspecialchars($_COOKIE['tema']) ?></strong>
    <?php else: ?>
      Nenhum cookie salvo ainda — usando o tema padrão (claro).
    <?php endif; ?>
  </div>
 
</div>
 
</body>
</html>