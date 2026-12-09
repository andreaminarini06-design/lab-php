<?php
/*
 * Esercizio 05 · La playlist
 * Livello: facile · Tempo: 10 minuti
 *
 * TODO 1: aggiungi due canzoni a $songs con array_push().
 * TODO 2: stampa quante canzoni ci sono con count().
 * TODO 3: con foreach ... endforeach stampa ogni canzone in un <li>.
 * TODO 4: copia l'array in $sorted, ordinalo con sort()
 *         e stampalo nella seconda lista.
 * Bonus:  stampa la prima e l'ultima canzone della playlist.
 *
 * Verifica: http://localhost/lab-php/es05-playlist/
 * Git:      prima crea il file .gitignore nella cartella lab-php (vedi la slide)
 *           git add .gitignore
 *           git commit -m "chore: aggiunge .gitignore"
 *           git add es05-playlist
 *           git commit -m "feat(es05): mostra la playlist"
 *           git push
 */

$songs = ["Vita spericolata", "Azzurro", "La cura", "Albachiara"];

// TODO 1
array_push($songs, "Villain");
array_push($songs, "Aizo");
// TODO 4
$sorted = $songs;
sort($sorted);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 05 · La playlist</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 05</p>
        <h1>La mia playlist</h1>
        <p class="muted"><?php echo count($songs) ?> canzoni</p>

        <div class="grid">
            <div class="card">
                <h2>In ordine di aggiunta</h2>
                <ol>
                    <?php foreach ($songs as $key => $value): ?>
                        <li> <?= $value ?> </li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <div class="card">
                <h2>In ordine alfabetico</h2>
                <ol>
                    <?php foreach ($sorted as $key => $value): ?>
                        <li> <?= $value ?> </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>

        <p class="muted">Bonus · prima: <?= $songs[0] ?>, ultima: <?= $songs[count($songs)-1] ?></p>
    </main>
</body>
</html>
