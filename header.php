<?php
// Topo compartilhado. Requer config/auth e exigirLogin feitos antes.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($tituloPagina) ? e($tituloPagina) : "Gerenciador de Contatos" ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topo">
        <a href="index.php" class="topo__logo">Contatos<span>.</span></a>
        <div class="topo__user">
            <span>Ola, <?= e(usuarioLogadoNome()) ?></span>
            <a href="logout.php" class="btn btn-pequeno">Sair</a>
        </div>
    </header>

    <main class="container">