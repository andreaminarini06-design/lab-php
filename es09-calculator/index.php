<?php
/*
 * Esercizio 09 · Calcolatrice
 * Livello: facile + · Tempo: 15 minuti
 *
 * TODO 1: se il form è stato inviato, leggi a, b e op da $_POST.
 * TODO 2: controlla con is_numeric() che a e b siano numeri;
 *         altrimenti salva in $error "Inserisci due numeri".
 * TODO 3: completa calculate() con if / elseif per + - * /
 *         e, prima di chiamarla, blocca la divisione per zero:
 *         $error = "Non si può dividere per zero".
 * TODO 4: se non ci sono errori salva il risultato in $result,
 *         metti $hasResult a true e lascia nei campi i valori inviati.
 *
 * Verifica: http://localhost/lab-php/es09-calculator/
 * Git:      git add es09-calculator
 *           git commit -m "feat(es09): aggiunge la calcolatrice"
 *           git push
 */

// Il simbolo da mostrare per ogni operazione
$symbols = ["+" => "+", "-" => "−", "*" => "×", "/" => "÷"];

function calculate(float $a, float $b, string $op): float
{
    // TODO 3
    return 0.0;
}

$a = "";
$b = "";
$op = "+";
$result = 0;
$hasResult = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // TODO 1

    // TODO 2

    // TODO 3 (divisione per zero) e TODO 4
}

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esercizio 09 · Calcolatrice</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <main>
        <p class="eyebrow">Esercizio 09</p>
        <h1>Calcolatrice</h1>

        <form method="post">
            <!-- TODO 4: nei value stampa $a e $b, così i numeri restano nei campi -->
            <input type="text" name="a" placeholder="es. 12.5" value="">
            <select name="op">
                <?php foreach ($symbols as $value => $symbol): ?>
                    <option value="<?= $value ?>" <?= $value == $op ? 'selected' : '' ?>><?= $symbol ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="b" placeholder="es. 3" value="">
            <button type="submit">Calcola</button>
        </form>

        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <?php if ($hasResult): ?>
            <div class="card">
                <p class="muted">Risultato</p>
                <h1><?= $a . " " . ($symbols[$op] ?? $op) . " " . $b . " = " . $result ?></h1>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
