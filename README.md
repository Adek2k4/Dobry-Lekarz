# Dobry Lekarz
Platforma webowa do wyszukiwania lekarzy i umawiania wizyt. Uzytkownicy moga przegladac profile specjalistow, rezerwowac terminy, wystawiac opinie oraz zglaszac naduzycia. Administrator zarzadza uzytkownikami, wizytami, opiniami, godzinami przyjec i zgłoszeniami.

## Funkcje
- wyszukiwarka lekarzy po specjalizacji, miescie i nazwisku
- profile lekarzy z opisem, adresami i godzinami przyjec
- rezerwacja wizyt oraz zmiana statusu
- opinie po zakonczonej wizycie
- zgloszenia (tickets) na lekarzy
- panel admina do zarzadzania uzytkownikami, wizytami i opiniami

## Stack
- Laravel 12 + Breeze
- Blade, Tailwind, Vite
- SQLite domyslnie (mozna zmienic na MySQL/PostgreSQL)

## Uruchomienie lokalne
```
composer install
cp .env.example .env
php artisan key:generate
```

SQLite (domyslnie):
```
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Migracje i dane startowe:
```
php artisan migrate:fresh --seed
```

Front-end:
```
npm install
npm run dev
```

Back-end:
```
php artisan serve
```

Alternatywnie mozesz uruchomic wszystko jednoczesnie:
```
composer run dev
```

## Zrzuty ekranu
![Ekran 1](assets/Zrzut%20ekranu%202026-05-10%20213033.png)
![Ekran 2](assets/Zrzut%20ekranu%202026-05-10%20213044.png)
![Ekran 3](assets/Zrzut%20ekranu%202026-05-10%20213317.png)
![Ekran 4](assets/Zrzut%20ekranu%202026-05-10%20213430.png)
![Ekran 5](assets/Zrzut%20ekranu%202026-05-10%20213448.png)

## Dane startowe
- admin: a@a.a / qwerasdf
- konta testowe (lekarze i pacjenci): haslo to "password"
