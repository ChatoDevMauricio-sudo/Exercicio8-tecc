<?php

session_start();
// Limpa a sessão e remove o cookie de usuário
session_unset();
session_destroy();
//o apagar do cookie n executei aqui para caso o usuario fizer login novamente facilitar no preenchimento dos dados.
header('Location: index.php');
exit();