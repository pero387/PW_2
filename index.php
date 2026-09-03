<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <form method="post" action="index.php">
	<label for="nome">Nome:</label>
	<input class="form-control mb-3" type="text" id="nome" name="nome" value="">
	<label for="email">E-mail:</label>
	<input class="form-control mb-3" type="email" id="email" name="email" value="">
	<label for="senha">Senha:</label>
	<input class="form-control mb-3" type="password" id="senha" name="senha">
	<button class="btn btn-dark" type="submit">Entrar</button>
	</form>
	<?php 
	
	if ($nome && $email && $senha == "") {
		echo "<p>Bem-vindo, $nome! Seu e-mail é $email.</p>";
	} 
	
	include 'header.php'; ?>
</body>
</html>