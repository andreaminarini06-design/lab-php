<?php
/*
 * Esercizio 02 · Scheda studente
 * Livello: facile · Tempo: 8 minuti
 *
 * TODO 1: crea una variabile per ogni tipo di dato:
 *         $firstName e $lastName (string), $age (int),
 *         $average (float), $enrolled (bool).
 * TODO 2: crea $fullName concatenando nome, uno spazio e cognome
 *         con l'operatore . e stampalo nel titolo.
 * TODO 3: stampa il cognome tutto in maiuscolo con strtoupper()
 *         e quante lettere ha il nome completo con strlen().
 * TODO 4: nel riquadro "Sotto il cofano" usa var_dump() su ogni variabile.
 *
 * Verifica: http://localhost/lab-php/es02-profile/
 * Git:      git diff          (guarda le righe che hai cambiato)
 *           git add es02-profile
 *           git commit -m "feat(es02): completa la scheda"
 *           git push
 */

// TODO 1
$firstName = "Anna";
$lastName = "Rossi";
$age = 21;
$average = 27.4
$enrolled = true;
// TODO 2
$fullname = $firstName . " " . $lastName;

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $fullName ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 02</p>
        <h1><?php echo strtoupper($fullName) ?></h1>

        <div class="card">
            <p>Cognome: <strong><!-- TODO 3 --></strong></p>
            <p>Età: <strong><!-- stampa $age --></strong> anni</p>
            <p>Media: <strong><!-- stampa $average --></strong></p>
            <p>Lettere nel nome completo: <strong><!-- TODO 3 --></strong></p>
        </div>

        <h2>Sotto il cofano</h2>
        <pre><!-- TODO 4 --></pre>
    </main>
</body>
</html>
