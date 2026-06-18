<?php
// Temas permitidos (whitelist para evitar valores inválidos)
$temas_validos = ['claro', 'escuro'];

if (isset($_GET['tema']) && in_array($_GET['tema'], $temas_validos)) {
    $tema = $_GET['tema'];

    // Salva a preferência em cookie por 30 dias
    setcookie('tema', $tema, time() + (30 * 24 * 60 * 60), '/');
}

// Redireciona de volta para a página principal
header('Location: index.php');
exit;