<?php
declare(strict_types=1);
/*
 * Esercizio 07 · Funzioni con i tipi
 * Livello: facile + · Tempo: 15 minuti
 *
 * Completa le quattro funzioni: nella pagina le verifiche
 * diventano verdi quando il risultato è giusto.
 *
 * TODO 1: shout() restituisce il testo in maiuscolo con un "!" in fondo.
 *         shout("ciao") → "CIAO!"
 * TODO 2: vatPrice() restituisce il prezzo con l'IVA (di default 22%).
 *         vatPrice(100) → 122.0     vatPrice(50, 10) → 55.0
 * TODO 3: average() restituisce la media dei numeri;
 *         se l'array è vuoto restituisce 0.0.
 * TODO 4: isPalindrome() dice se una parola si legge uguale nei due sensi,
 *         ignorando maiuscole e spazi: isPalindrome("Anna") → true
 *
 * Verifica: http://localhost/lab-php/es07-functions/
 * Git:      un commit per ogni funzione che diventa verde, poi un push:
 *           git add es07-functions
 *           git commit -m "feat(es07): aggiunge shout()"
 *           ...
 *           git push
 */

function shout(string $text): string
{
    // TODO 1
    return strtoupper($text) . "!";
}

function vatPrice(float $price, float $vat = 22): float
{
    // TODO 2
    return $price + ($price * $vat / 100);
}

function average(array $numbers): float
{
    // TODO 3
    if(count($numbers) != 0){
        $average = 0;
        for ($i=0; $i < count($numbers); $i++) { 
            $average += $numbers[$i];
        }
        return $average/count($numbers);
    } else {
        return 0.0;
    }
    
}

function isPalindrome(string $word): bool
{
    // TODO 4
    $word = strtolower(str_replace(" ", "", $word));
    $a = "";
     for ($i = strlen($word) - 1; $i >= 0; $i--) {
            $a = $a . $word[$i];
    }
    if ($a == $word) {
        return true;
    } else {
        return false;
    }
}

// Bonus: togli il commento alla riga qui sotto. Cosa succede con strict_types?
// echo vatPrice("100");

/* ---------- Da qui in giù non serve modificare nulla ---------- */

function check(string $call, mixed $actual, mixed $expected): array
{
    if (is_float($expected)) {
        $passed = (is_int($actual) || is_float($actual)) && abs($actual - $expected) < 0.001;
    } else {
        $passed = $actual === $expected;
    }
    return [
        "call" => $call,
        "expected" => var_export($expected, true),
        "actual" => var_export($actual, true),
        "passed" => $passed,
    ];
}

$checks = [
    check('shout("ciao")', shout("ciao"), "CIAO!"),
    check('shout("php")', shout("php"), "PHP!"),
    check('vatPrice(100)', vatPrice(100), 122.0),
    check('vatPrice(50, 10)', vatPrice(50, 10), 55.0),
    check('average([18, 24, 30])', average([18, 24, 30]), 24.0),
    check('average([])', average([]), 0.0),
    check('isPalindrome("Anna")', isPalindrome("Anna"), true),
    check('isPalindrome("I topi non avevano nipoti")', isPalindrome("I topi non avevano nipoti"), true),
    check('isPalindrome("Laboratorio")', isPalindrome("Laboratorio"), false),
];

$passed = 0;
foreach ($checks as $check) {
    if ($check["passed"]) {
        $passed++;
    }
}

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 07 · Funzioni con i tipi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 07</p>
        <h1>Funzioni con i tipi</h1>
        <p class="muted"><?= $passed ?> verifiche superate su <?= count($checks) ?></p>

        <table>
            <tr><th>Chiamata</th><th>Atteso</th><th>Ottenuto</th><th></th></tr>
            <?php foreach ($checks as $check): ?>
                <tr>
                    <td><code><?= $check["call"] ?></code></td>
                    <td><code><?= $check["expected"] ?></code></td>
                    <td><code><?= $check["actual"] ?></code></td>
                    <td class="<?= $check["passed"] ? 'ok' : 'ko' ?>"><?= $check["passed"] ? '✓' : '✗' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>
