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

// TODO 4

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
        <p class="muted"><!-- TODO 2 --> canzoni</p>

        <div class="grid">
            <div class="card">
                <h2>In ordine di aggiunta</h2>
                <ol>
                    <!-- TODO 3 -->
                </ol>
            </div>
            <div class="card">
                <h2>In ordine alfabetico</h2>
                <ol>
                    <!-- TODO 4 -->
                </ol>
            </div>
        </div>

        <p class="muted">Bonus · prima: <!-- ... -->, ultima: <!-- ... --></p>
    </main>
</body>
</html>
