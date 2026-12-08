<?php
/*
 * Esercizio 10 · Il carrello
 *
 * TODO 6: come in index.php avvia la sessione, includi i file
 *         e assicurati che il carrello esista.
 *         Poi stampa una riga della tabella per ogni prodotto nel carrello:
 *         nome, quantità, prezzo e subtotale (prezzo × quantità).
 * TODO 7: in includes/functions.php completa cartTotal(),
 *         usata qui sotto per il totale.
 * TODO 8: gestisci le azioni, poi torna su cart.php con header() ed exit:
 *         ?remove=ID  toglie il prodotto dal carrello (unset)
 *         ?empty=1    svuota il carrello
 */

// TODO 6

// TODO 8

$pageTitle = "Carrello";
require "includes/header.php";
?>
        <h1>Carrello</h1>

        <?php if (count($_SESSION["cart"] ?? []) == 0): ?>
            <p class="muted">Il carrello è vuoto. <a href="index.php">Torna al catalogo</a></p>
        <?php else: ?>
            <table>
                <tr><th>Prodotto</th><th>Quantità</th><th>Prezzo</th><th>Subtotale</th><th></th></tr>
                <!-- TODO 6: una riga per prodotto, con il link "Rimuovi" verso ?remove=ID -->
                <tr>
                    <th colspan="3">Totale</th>
                    <th><?= formatPrice(cartTotal($_SESSION["cart"], $products)) ?></th>
                    <th></th>
                </tr>
            </table>
            <p><a class="button" href="?empty=1">Svuota il carrello</a></p>
        <?php endif; ?>
<?php require "includes/footer.php"; ?>
