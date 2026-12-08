# Laboratorio PHP

Ingegneria dei sistemi web 2026/2027 · Dott. Alex Testa

## Preparazione (una volta sola)

1. Avvia **Apache** dal pannello di XAMPP.
2. Su GitHub crea il repository `lab-php` (solo con il README).
3. Clonalo dentro htdocs:

   ```
   cd C:\xampp\htdocs
   git clone https://github.com/<utente>/lab-php.git
   cd lab-php
   ```

   Su macOS la cartella è `/Applications/XAMPP/htdocs`, su Linux `/opt/lampp/htdocs`.
4. Copia in `lab-php` tutto il contenuto di questo zip: `ISTRUZIONI.md`, `assets/` e le cartelle degli esercizi.
5. Primo commit:

   ```
   git add .
   git commit -m "chore: aggiunge il materiale"
   git push
   ```

6. Apri http://localhost/lab-php/es01-hello/

## Per ogni esercizio

1. Apri `index.php`: in cima c'è la consegna, nel codice i `TODO`.
2. Completa il codice e ricarica la pagina nel browser.
3. Salva il lavoro su GitHub (i comandi esatti sono in cima a ogni file):

   ```
   git add esNN-nome
   git commit -m "feat(esNN): descrizione breve"
   git push
   ```

## Gli esercizi

| # | Cartella | Argomento | Livello |
|---|---|---|---|
| 01 | es01-hello | echo, variabili, date() | Facile |
| 02 | es02-profile | tipi, stringhe, var_dump() | Facile |
| 03 | es03-greeting | if, elseif, operatore ternario | Facile |
| 04 | es04-times-table | cicli for annidati | Facile |
| 05 | es05-playlist | array indicizzati, foreach | Facile |
| 06 | es06-movies | array associativi, elenchi di record | Facile + |
| 07 | es07-functions | funzioni con i tipi, strict_types | Facile + |
| 08 | es08-query-string | $_GET, ??, link | Facile + |
| 09 | es09-calculator | form, $_POST, controlli | Facile + |
| 10 | es10-cart | include, sessioni, carrello | Extra · medio |

Git, passo dopo passo: `git diff` (02), `git log --oneline` (04), `.gitignore` (05), commit piccoli (07), branch e merge (10).
