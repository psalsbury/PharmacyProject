# PharmaIQ (louisesalsbury.com)

Pharmacy education quiz site served at https://louisesalsbury.com.

## Layout

- `public_html/` mirrors the live web root `/var/www/louisesalsbury.com/public_html`.
  - `index.html`: quiz front end
  - `api/round.php`: drug interaction round (5 "risk" + 5 "no interaction flagged" pairs)
  - `api/class-round.php`: drug class round (10 drugs, multiple choice)
  - `evidence.php?id=N`: evidence and source page for one interaction
- `db/pharmacy_quiz.sql`: SQL dump of the quiz database. Live copy is
  `/var/lib/louisesalsbury/pharmacy_quiz.sqlite` (owned by `www-data`, opened read-only by the PHP).

Requires PHP 8.1+ with `pdo_sqlite`.

## Rebuilding the database

```sh
sudo install -d -o www-data -g www-data -m 750 /var/lib/louisesalsbury
sqlite3 /tmp/pharmacy_quiz.sqlite < db/pharmacy_quiz.sql
sudo install -o www-data -g www-data -m 640 /tmp/pharmacy_quiz.sqlite /var/lib/louisesalsbury/pharmacy_quiz.sqlite
```

## Updating the dump after changing the live database

```sh
sqlite3 /var/lib/louisesalsbury/pharmacy_quiz.sqlite .dump > db/pharmacy_quiz.sql
```

Educational use only, not medical advice. "No interaction flagged" means only that the pair is
not flagged in this curated dataset; it does not prove a combination is safe.
