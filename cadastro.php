<?php 
include 'header.php';
$cookie_nome = "nome.teste";
$cookie_email = "email.teste@exemplo.com";
$cookie_senha = "senha123";
setcookie( $_cookie_nome, $cookie_email, $cookie_senha, time() + (86400 * 30), "/"); // 86400 = 1 day
?>