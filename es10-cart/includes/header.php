<?php
// Inizio della pagina e menu: lo includono sia index.php sia cart.php.
// Prima di includerlo la pagina definisce $pageTitle.
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 10 · <?= $pageTitle ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <a href="index.php" class="<?= $pageTitle == 'Catalogo' ? 'active' : '' ?>">Catalogo</a>
        <a href="cart.php" class="<?= $pageTitle == 'Carrello' ? 'active' : '' ?>">Carrello (<?= cartCount($_SESSION["cart"] ?? []) ?>)</a>
    </nav>
    <main>
        <p class="eyebrow">Esercizio 10 · Extra</p>
