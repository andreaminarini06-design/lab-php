<?php
/*
 * Esercizio 01 · Ciao, PHP
 * Livello: facile · Tempo: 5 minuti
 *
 * Una pagina che cambia da sola ogni giorno.
 *
 * TODO 1: crea la variabile $name con il tuo nome
 *         e la variabile $course con il nome del corso.
 * TODO 2: nel titolo <h1> stampa "Ciao, {nome}!" con echo.
 * TODO 3: nel paragrafo stampa "Benvenuto al corso di {corso}".
 * TODO 4: stampa la data di oggi con date("d/m/Y").
 *
 * Verifica: http://localhost/lab-php/es01-hello/
 * Git:      git status
 *           git add es01-hello
 *           git commit -m "feat(es01): stampa saluto e data"
 *           git push
 */

// TODO 1
$name = "Alex";
$course = "Ingegnerie dei Sistemi Web"
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 01 · Ciao, PHP</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 01</p>
        <h1><?= "Ciao . $name . !" ?></h1>
        <p><?= "Benvenuto al corso di . $course . !" ?></p>
        <p class="muted"><?= "Oggi è il date{"d/m/Y"} ?></p>

        <!-- Esempio già pronto: echo stampa il risultato di una funzione -->
        <p class="muted">Pagina generata da PHP <?php echo phpversion(); ?></p>
    </main>
</body>
</html>
