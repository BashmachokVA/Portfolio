README.md — MNTN Project

DANE LOGOWANIA
Admin: admin
Email: admin@mntn.com
Hasło: secret
Użytkownik testowy (Kowalski):
Email: kowalski@gmail.com
Hasło: 1234kowalski

KOLEJNOŚĆ IMPORTU SQL

Najpierw importuj plik główny — tworzy bazę danych, wszystkie tabele i podstawowe dane:
mntn_db.sql
Następnie importuj plik z dodatkowymi danymi testowymi — użytkownicy, produkty, zamówienia, newsletter:
seed_extra.sql

Ważne — seed_extra.sql musi być importowany po mntn_db.sql, ponieważ korzysta z podzapytań odwołujących się do emaili wstawionych w pierwszym pliku. Import w odwrotnej kolejności spowoduje błędy foreign key.

KONFIGURACJA BAZY
Przed uruchomieniem otwórz plik auth/db.php i uzupełnij dane połączenia:
define('DB_HOST', 'localhost');
define('DB_NAME', 'mntn_db');
define('DB_USER', 'root');      // twój użytkownik MySQL
define('DB_PASS', '');          // twoje hasło MySQL

STRUKTURA 
/
├── home.php                   — strona główna
├── about_us.php               — strona O nas
├── blog.php                   — blog
├── account.php                — logowanie / rejestracja
├── dashboard.php              — panel użytkownika
├── user_api.php               — API użytkownika
├── equipment.php              — produkty
├── equipment_api.php          — publiczne API produktów
├── auth/
│   ├── db.php                 — konfiguracja bazy danych
│   ├── login.php              — obsługa logowania
│   ├── register.php           — obsługa rejestracji
│   └── logout.php             — wylogowanie
├── admin/
│   ├── dashboard.php          — panel administratora
│   └── api.php                — API panelu admina
├── partials/
│   └── nav.php                — wspólna nawigacja
├── css/                       — arkusze stylów
├── js/                        — skrypty
├── images/                    — obrazy (bg_main.png itd.)
└── sql/
    ├── mntn_db.sql            — schemat + dane bazowe
    └── seed_extra.sql         — dodatkowe dane testowe