<?php
/*
 * Esercizio 08 · Saluti dall'URL
 * Livello: facile + · Tempo: 10 minuti
 *
 * La pagina legge i dati dalla query string, ad esempio:
 *   http://localhost/lab-php/es08-query-string/?name=Anna&lang=en
 *
 * TODO 1: leggi "name" da $_GET; se manca usa "ospite" (operatore ??).
 * TODO 2: leggi "lang" da $_GET; se manca usa "it".
 * TODO 3: prendi il saluto da $greetings; se la lingua non esiste
 *         usa quello italiano.
 * TODO 4: con un foreach su $greetings crea un link per ogni lingua
 *         che mantenga il nome: ?name=Anna&lang=en
 *         Il link della lingua attuale ha class="active".
 *
 * Verifica: prova l'URL qui sopra, poi togli name o lang.
 * Git:      git add es08-query-string
 *           git commit -m "feat(es08): saluto dalla query string"
 *           git push
 */

$greetings = [
    "it" => "Ciao",
    "en" => "Hello",
    "es" => "Hola",
    "fr" => "Bonjour",
];

// TODO 1
$name = "";

// TODO 2
$lang = "";

// TODO 3
$greeting = "";

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 08 · Saluti dall'URL</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 08</p>
        <h1><?= $greeting ?>, <?= $name ?>!</h1>

        <h2>Cambia lingua</h2>
        <ul class="pill-list">
            <!-- TODO 4: per ogni lingua un <li><a href="?name=...&lang=...">it</a></li> -->
        </ul>

        <h2>Cambia nome</h2>
        <!-- Un form con method="get": i campi finiscono nella query string -->
        <form method="get">
            <input type="text" name="name" placeholder="Il tuo nome" value="<?= $name ?>">
            <input type="hidden" name="lang" value="<?= $lang ?>">
            <button type="submit">Invia</button>
        </form>
    </main>
</body>
</html>
