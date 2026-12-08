<?php
/*
 * Esercizio 03 · Buongiorno o buonasera?
 * Livello: facile · Tempo: 8 minuti
 *
 * TODO 1: con if / elseif / else salva in $greeting il saluto giusto:
 *         prima delle 12 "Buongiorno", prima delle 18 "Buon pomeriggio",
 *         altrimenti "Buonasera".
 * TODO 2: stampa il saluto nel titolo, seguito da "!".
 * TODO 3: in base a $grade salva in $verdict il giudizio:
 *         sotto 18 "Non superato", sotto 27 "Superato",
 *         sotto 30 "Ottimo", con 30 "Il massimo!".
 * TODO 4: con l'operatore ternario salva in $gradeClass
 *         "ok" se il voto è almeno 18, altrimenti "ko",
 *         e aggiungilo alla class del voto.
 *
 * Prova a cambiare $grade (15, 22, 28, 30) e ricarica la pagina.
 * Verifica: http://localhost/lab-php/es03-greeting/
 * Git:      git add es03-greeting
 *           git commit -m "feat(es03): saluto in base all'ora"
 *           git push
 */

date_default_timezone_set("Europe/Rome"); // usiamo l'ora italiana

$hour = date("H");   // l'ora attuale, da 00 a 23
$grade = 28;         // il voto dell'esame

// TODO 1
if($hour < 12){
    $greeting = "Buongiorno";
} elseif ($hour < 18){
    $greeting = "Buon pomeriggio";
} else {
    $greeting = "Buonasera";
}
// TODO 3
if($grade < 18){
    $verdict = "Non superato";
} elseif ($hour < 27){
    $verdict = "Superato";
} elseif ($grade < 30) {
    $verdict = "Buonasera";
} else {
    $verdict = "Il massimo!";
}
// TODO 4
$gradeClass = $grade >= 18 ? "ok" : "ko";
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 03 · Buongiorno o buonasera?</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 03</p>
        <h1><?php echo $greeting . "!" ?></h1>
        <p class="muted">Sono le <?php echo date("H:i"); ?></p>

        <div class="card">
            <!-- TODO 4: nella class di <strong> aggiungi $gradeClass -->
            <p>Voto: <strong class="grade <?= $gradeClass ?> "><?php echo $grade; ?></strong></p>
            <p><?php echo $verdict ?></p>
        </div>
    </main>
</body>
</html>
