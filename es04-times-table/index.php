<?php
/*
 * Esercizio 04 · Tavola pitagorica
 * Livello: facile · Tempo: 10 minuti
 *
 * TODO 1: con un ciclo for genera le celle <th> dell'intestazione,
 *         da 1 a $size.
 * TODO 2: con due cicli for annidati genera le righe della tabella:
 *         ogni cella contiene riga × colonna.
 * TODO 3: evidenzia le celle della diagonale (riga uguale a colonna)
 *         con class="highlight".
 * TODO 4: cambia $size in 12: la tabella si deve adattare da sola.
 *
 * Suggerimento: dentro l'HTML usa la sintassi alternativa
 *               for (...): ... endfor;
 *
 * Verifica: http://localhost/lab-php/es04-times-table/
 * Git:      git add es04-times-table
 *           git commit -m "feat(es04): genera la tabella"
 *           git push
 *           git log --oneline     (guarda la storia dei commit)
 */

$size = 10; // quante righe e quante colonne

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 04 · Tavola pitagorica</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 04</p>
        <h1>Tavola pitagorica</h1>
        <p class="muted"><?php echo "$size × $size"; ?></p>

        <table class="times">
            <tr>
                <th>×</th>
                <!-- TODO 1: una <th> per ogni colonna, da 1 a $size -->
                    for (): … endfor
            </tr>
            <!-- TODO 2: una <tr> per ogni riga. Dentro: una <th> con il numero
                 della riga e poi una <td> per ogni colonna, con riga × colonna -->
            <!-- TODO 3: le celle con riga uguale a colonna hanno class="highlight" -->
        </table>
    </main>
</body>
</html>
