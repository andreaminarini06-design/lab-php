<?php
// Le funzioni del negozio

// Formatta un prezzo all'italiana: 9.9 → "9,90 €" (già pronta)
function formatPrice(float $price): string
{
    return number_format($price, 2, ",", ".") . " €";
}

// TODO 5: restituisce il numero totale di pezzi nel carrello.
// Il carrello è un array id => quantità: [1 => 2, 3 => 1] → 3
function cartCount(array $cart): int
{
    return 0;
}

// TODO 7: restituisce il totale del carrello:
// per ogni prodotto nel carrello, prezzo × quantità.
function cartTotal(array $cart, array $products): float
{
    return 0.0;
}
