<?php

session_start();

//Recuperaçao e limpa de dados do POST //

$usuario = trim($_POST['usuario'] ?? '');
$senha = trim($_POST['senha'] ?? '');

//validar credenciais né xiru //

if ($usuario === 'admin' && $senha === '1234') {
    //Credenciais válidas
    $_SESSION['usuario'] = $usuario;

    //Verifica se o usuário marcou a opção "Lembrar-me"
    if (isset($_POST['lembrar'])) {
        setcookie('usuario', $usuario, time() + (30 * 24 * 60 * 60), '/'); // Cookie válido por 30 dias
    } else {
        setcookie('usuario', '', time() - 3600, '/'); // Remove o cookie se não marcado
    }

    header('Location: bemvindo.php');
    exit();
} else {
    //Credenciais inválidas xiruzao
    $_SESSION['erro'] = 'Usuário ou senha inválidos.';
    header('Location: index.php');
    exit();
}