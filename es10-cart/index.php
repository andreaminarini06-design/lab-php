<?php
/*
 * Esercizio 10 · Extra: mini negozio con carrello
 * Livello: extra, medio · Tempo: 30 minuti
 *
 * Git: lavora su un branch (vedi la slide)
 *        git checkout -b feature/es10-cart
 *      ...commit sul branch, poi
 *        git checkout main
 *        git merge feature/es10-cart
 *        git push
 *
 * TODO 1: avvia la sessione e includi con require
 *         includes/products.php e includes/functions.php.
 * TODO 2: se in sessione non c'è ancora il carrello, crealo vuoto:
 *         $_SESSION["cart"] = $_SESSION["cart"] ?? [];
 * TODO 3: stampa una card per ogni prodotto con nome, prezzo (formatPrice)
 *         e un link "Aggiungi al carrello" verso ?add=ID.
 * TODO 4: se l'URL contiene ?add=ID e l'ID esiste in $products,
 *         aumenta di 1 la quantità di quel prodotto nel carrello.
 * TODO 5: in includes/functions.php completa cartCount():
 *         il menu mostra quanti pezzi ci sono nel carrello.
 * TODO 6, 7 e 8: in cart.php e in includes/functions.php.
 *
 * Verifica: http://localhost/lab-php/es10-cart/
 */

// TODO 1

// TODO 2

// TODO 4
// Dopo aver aggiunto il prodotto torna al catalogo "pulito":
// così, ricaricando la pagina, il prodotto non viene aggiunto di nuovo.
//     header("Location: index.php");
//     exit;

$pageTitle = "Catalogo";
require "includes/header.php";
?>
        <h1>Catalogo</h1>

        <div class="grid">
            <!-- TODO 3: una card per prodotto:
                 <div class="card"> nome, prezzo, <a class="button" href="?add=ID">Aggiungi al carrello</a> </div> -->
        </div>
<?php require "includes/footer.php"; ?>
