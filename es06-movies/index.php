<?php
/*
 * Esercizio 06 · Catalogo film
 * Livello: facile + · Tempo: 12 minuti
 *
 * TODO 1: stampa il film in evidenza ($featured) con un foreach
 *         chiave => valore: un <dt> per la chiave e un <dd> per il valore.
 * TODO 2: stampa una riga della tabella per ogni film di $movies:
 *         titolo, anno, regista e voto.
 * TODO 3: aggiungi class="highlight" alle righe dei film
 *         con voto almeno 8.5.
 * TODO 4: calcola la media dei voti con un ciclo e salvala in $average,
 *         arrotondata a una cifra decimale: round($media, 1).
 *
 * Verifica: http://localhost/lab-php/es06-movies/
 * Git:      git add es06-movies
 *           git commit -m "feat(es06): mostra il catalogo"
 *           git push
 */

// Un array associativo: le chiavi sono le etichette da mostrare
$featured = [
    "Titolo" => "Nuovo Cinema Paradiso",
    "Anno" => 1988,
    "Regista" => "Giuseppe Tornatore",
];

// Un elenco di record: ogni film è un array associativo
$movies = [
    ["title" => "Ladri di biciclette", "year" => 1948, "director" => "Vittorio De Sica", "rating" => 8.3],
    ["title" => "8½", "year" => 1963, "director" => "Federico Fellini", "rating" => 8.1],
    ["title" => "Il buono, il brutto, il cattivo", "year" => 1966, "director" => "Sergio Leone", "rating" => 8.8],
    ["title" => "La vita è bella", "year" => 1997, "director" => "Roberto Benigni", "rating" => 8.6],
    ["title" => "La grande bellezza", "year" => 2013, "director" => "Paolo Sorrentino", "rating" => 7.7],
    ["title" => "Perfetti sconosciuti", "year" => 2016, "director" => "Paolo Genovese", "rating" => 7.7],
];

// TODO 4
$average = 0;
foreach ($movies as $movie) {
    $average += $movie["rating"];
}
$average = round($average / count($movies), 1);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 06 · Catalogo film</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 06</p>
        <h1>Catalogo film</h1>

        <h2>In evidenza</h2>
        <dl class="card">
            <?php foreach ($featured as $key => $value): ?>
            <dt><?= $key ?></dt> <dd><?= $value ?></dd> 
            <?php endforeach; ?>
        </dl>

        <h2>Tutti i film</h2>
        <table>
            <tr><th>Titolo</th><th>Anno</th><th>Regista</th><th>Voto</th></tr>
            <?php foreach ($movies as $key => $movie): ?>
                <tr class="<?= $movie["rating"] >= 8.5 ? 'highlight' : '' ?>">
                <?php foreach ($movie as $key => $value): ?>
                    <td><?= $value ?></td>
                <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="muted">Media dei voti: <?= $average ?></p>
    </main>
</body>
</html>
