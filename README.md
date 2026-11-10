# IIS — Swimming Pool Information System

VUT FIT project for managing swimming pools, admission tickets, passes, courses,
attendance, and customer accounts.

## Ako si pripraviť projekt

Projekt má **minimálnu spustiteľnú Laravel kostru**. Stránka `/courses` zobrazuje
dva ukážkové kurzy z PHP poľa. Na spustenie nepotrebuješ databázu ani frontendové
nástroje; stačia PHP a Composer.

### 1. Nainštaluj potrebné nástroje

| Nástroj | Na čo slúži | Odkaz na inštaláciu |
| --- | --- | --- |
| Git | Stiahnutie projektu a zdieľanie zmien. | [Stiahnuť Git](https://git-scm.com/downloads/) |
| PHP 8.3 alebo novšie z radu 8.x | Spúšťanie PHP kódu a Laravelu. | [PHP — inštalácia podľa systému](https://www.php.net/manual/en/install.php) |
| Composer 2 | Stiahnutie PHP knižníc podľa konfigurácie projektu. | [Stiahnuť Composer](https://getcomposer.org/download/) |

Najprv nainštaluj PHP, potom Composer. Na Windows použi Composer Windows Installer
z uvedenej stránky; počas inštalácie vyber svoje `php.exe`. Na Linuxe a macOS
postupuj podľa návodu pre svoj systém na odkazovaných stránkach.

Po inštalácii otvor nový terminál a over:

```sh
git --version
php -v
composer --version
```

Všetky tri príkazy musia vypísať verziu. Node.js, npm ani MySQL na tento krok
zatiaľ nepotrebuješ.

### 2. Stiahni repozitár

V termináli prejdi do priečinka, kde chceš mať projekt, a spusti:

```sh
git clone https://github.com/Krucek05/IIS.git
cd IIS
```

Ak už repozitár máš, znova ho neklonuj — otvor jeho existujúci priečinok.
Ak GitHub odmietne prístup, over prihlásenie a prístup svojho účtu k repozitáru.

### 3. Nainštaluj Laravel závislosti

V priečinku `IIS`, kde sa nachádza `composer.json`, spusti:

```sh
composer install
composer check-platform-reqs
composer show laravel/framework
```

Prvý príkaz stiahne knižnice do `vendor/`. Druhý overí PHP a jeho rozšírenia.
Tretí vypíše nainštalovanú verziu Laravelu.

### 4. Priprav lokálne nastavenia a spusti aplikáciu

Pri prvom spustení skopíruj `.env.example` do `.env`. Nasledujúci príkaz funguje
aj na Windows a existujúci `.env` neprepíše:

```sh
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php artisan serve --host=127.0.0.1 --no-reload
```

Otvor **<http://127.0.0.1:8000/courses>**. Uvidíš dva kurzy a ich kapacity.
Adresa `/` presmeruje na zoznam kurzov. Server zastavíš pomocou `Ctrl+C`.

- `.env` obsahuje tvoje lokálne nastavenia a nepatrí do Gitu.
- `key:generate` vytvorí kľúč pre šifrovanie Laravelu; spusti ho iba pri vytvorení
  nového `.env`, nie pri každom štarte.
- `artisan` je príkazový nástroj Laravelu; `serve` spustí lokálny vývojový server.
- `--no-reload` zachová aj nastavenia lokálnej PHP inštalácie. Po zmene `.env`
  server reštartuj; pri zmene PHP alebo Blade stačí obnoviť stránku.

Pri ďalšom spustení stačí posledný príkaz `php artisan serve ...`.
Sessions a cache sa ukladajú do súborov v `storage/`, preto MySQL zatiaľ netreba.
`APP_DEBUG=true` v `.env.example` slúži na lokálny vývoj; na verejnom hostingu použi
`APP_DEBUG=false` a ako koreň webu nastav priečinok `public/`.

### 5. Keď pribudnú zmeny od spoluhráčov

Po uložení vlastnej práce do commitu spusti vo svojej pracovnej vetve:

```sh
git pull --ff-only
composer install
```

Pri bežnom stiahnutí projektu používaj `composer install`. Príkaz `composer update`
mení verzie závislostí; používaj ho až po dohode s tímom.
Ak `git pull --ff-only` odmietne pokračovať, vetvy sa rozišli — zmeny treba zlúčiť,
nie vymazať vlastnú prácu.

### 6. Automatické formátovanie PHP vo VS Code

Na jednotný štýl PHP kódu používame **Laravel Pint**. Každý člen tímu si po
stiahnutí zmien pripraví prostredie:

1. V koreňovom priečinku projektu spusti `composer install`. Nainštaluje aj Pint
   z vývojových závislostí; nemusíš ho znova pridávať cez `composer require`.
2. Vo VS Code nainštaluj rozšírenie **Laravel Pint** od **Open Southeners**
   (`open-southeners.laravel-pint`). Nájdeš ho cez Extensions (`Ctrl+Shift+X`).
3. Over, že máš dostupné PHP: `php -v`. PHP musí vedieť spustiť aj rozšírenie
   vo VS Code. Lokálny priečinok `.tools/` sa spoluhráčom cez Git neprenáša.
4. Otvor priečinok `IIS` vo VS Code. Súbor `.vscode/settings.json` už nastavuje
   Pint ako predvolený formatter pre PHP a zapína formátovanie pri uložení.

Po nastavení sa PHP súbor automaticky naformátuje pri každom uložení.
Nastavenia zdieľame cez Git, ale rozšírenie si každý inštaluje samostatne.
Ak formátovanie nefunguje, skontroluj inštaláciu rozšírenia, dostupnosť PHP
a to, či si spustil `composer install`.

Pint môžeš spustiť aj ručne z koreňa projektu:

```sh
./vendor/bin/pint        # Opraví formátovanie PHP súborov
./vendor/bin/pint --test # Skontroluje formátovanie bez úprav súborov
```

Pri zdieľaní tejto konfigurácie patria do commitu `.vscode/settings.json`,
`composer.json` a `composer.lock`. Priečinok `vendor/` do Gitu nepatrí.
Toto nastavenie sa týka PHP; Blade šablóny, CSS a JavaScript potrebujú samostatné
nastavenia formattera.

### Čo znamenajú súbory

| Súbor alebo priečinok | Význam | Patrí do Gitu? |
| --- | --- | --- |
| `composer.json` | Zoznam požadovaných knižníc a verzií PHP; JSON je formát konfigurácie. | Áno |
| `composer.lock` | Presné verzie knižníc, aby mal celý tím rovnaké závislosti. | Áno |
| `vendor/` | Knižnice stiahnuté Composerom. Neupravuj ich ručne. | Nie |
| `.tools/` | Lokálne PHP a Composer pripravené iba v pôvodnom pracovnom prostredí. | Nie |
| `.gitignore` | Pravidlá, ktoré súbory Git nemá pridávať. | Áno |

### Keď niečo nefunguje

- **`php` alebo `composer` sa nenašiel:** skontroluj inštaláciu a nastavenie `PATH`,
  potom znovu otvor terminál.
- **Composer hlási chýbajúce `ext-...`:** nainštaluj alebo povoľ uvedené PHP rozšírenie.
  Príkaz `php --ini` ukáže, ktorý konfiguračný súbor používa PHP v termináli.
- **Composer hlási nesprávnu verziu PHP:** over `php -v`; terminál môže používať inú
  inštaláciu PHP. Neobchádzaj kontrolu cez `--ignore-platform-reqs`.
- **Nenašiel sa `composer.json`:** prejdi cez `cd IIS` do koreňa projektu.

### Iba pre pôvodné pracovné prostredie

Ak tu už existuje `.tools/bin/php`, lokálne nástroje sprístupníš z koreňa projektu:

```sh
export PATH="$PWD/.tools/bin:$PATH"
```

Tento príkaz platí pre aktuálny terminál v pôvodnom prostredí. Spoluhráči po
klonovaní priečinok `.tools/` nemajú; použijú vlastnú inštaláciu z kroku 1.

## Ako kostra funguje

```text
Prehliadač otvorí /courses
    → public/index.php spustí Laravel
    → bootstrap/app.php načíta webové routy
    → routes/web.php vyberie CourseController::index()
    → controller pripraví pole $courses
    → resources/views/courses/index.blade.php vytvorí HTML
    → prehliadač zobrazí zoznam
```

| Miesto | Úloha | Kedy ho upravovať |
| --- | --- | --- |
| `routes/web.php` | Spája adresu s metódou controllera. | Keď pridávaš novú adresu, napríklad `/pools`. |
| `app/Http/Controllers/CourseController.php` | Pripravuje údaje pre zoznam kurzov. | Tu začni s backendom. |
| `resources/views/courses/index.blade.php` | Zobrazuje údaje ako HTML. | Tu pracuje frontend spoluhráč. |
| `app/Enums/Role.php` | Definuje názvy rolí. | Keď riešite používateľské role. |
| `config/` | Malé úpravy predvolených nastavení Laravelu. | Keď potrebuješ zmeniť správanie aplikácie. |
| `bootstrap/`, `public/index.php`, `artisan` | Spustenie frameworku cez web alebo terminál. | Na začiatku ich stačí nechať tak. |
| `storage/` | Automaticky vytvárané logy, sessions a cache. | Pri hľadaní chyby pozri `storage/logs/laravel.log`. |

**Prvé cvičenie:** v `CourseController.php` pridaj do poľa `$courses` tretí kurz
s položkami `name` a `capacity`, ulož súbor a obnov `/courses`. Objaví sa v zozname
bez úpravy šablóny.

V PHP sa premenné začínajú `$`. Zápis `['name' => 'Plávanie']` vytvorí pole
s pomenovanou položkou. `return view(...)` vyberie šablónu a odovzdá jej údaje.
V Blade `@foreach` prejde pole a `{{ ... }}` vypíše hodnotu s HTML escapovaním.

Priečinky modelov a databázových migrácií doplníme pri práci s databázou.
Verejný zoznam kurzov zatiaľ nepotrebuje prihlásenie ani kontrolu rolí.


## Registrácia, prihlásenie a odhlásenie

Backend používa MySQL a Laravel session. Login a registračné views ešte nemáme;
úspešné požiadavky zatiaľ vracajú JSON so správou v poli `message`.

- `POST /register`: prijíma `first_name`, `last_name`, unikátny `email`,
  `password` (aspoň 8 znakov) a zhodné `password_confirmation`. Vytvorí aktívneho
  zákazníka a vráti HTTP `201`. Model `User` heslo zahashuje. Registrácia sama
  používateľa neprihlási; rolu vždy určuje server ako `customer`.
- `POST /login`: prijíma `email` a `password`. `LoginController` cez
  `Auth::attempt()` overí heslo aj `is_active`, prihlási používateľa a obnoví ID
  session. Úspech vracia HTTP `200`. Všetky tri roly používajú rovnaký login.
  Nesprávne údaje a neaktívny účet vracajú rovnakú všeobecnú chybu.
- `POST /logout`: `LogoutController` odhlási používateľa, zneplatní session
  a obnoví CSRF token. Vracia HTTP `200`; bezpečne funguje aj pri opakovanom
  odhlásení. `GET /logout` nie je podporované.

Pri predvolenom `SESSION_DRIVER=file` platí session 120 minút od poslednej
požiadavky, ktorá ju používa. Dobu možno nastaviť cez `SESSION_LIFETIME` v `.env`
(v minútach). Po vypršaní session ďalšia požiadavka používateľa už nerozpozná
ako prihláseného; otvorená stránka sa sama automaticky nepresmeruje.

Pri požiadavke s hlavičkou `Accept: application/json` vracia neúspešná validácia
HTTP `422` a chyby v poli `errors`. Webové routy vyžadujú session cookie a CSRF
token; bez platného tokenu vrátia `419`. Blade formuláre musia obsahovať `@csrf`.
Pri JavaScript požiadavkách zachovaj cookies a posielaj CSRF token aj hlavičku
`Accept: application/json`. Po prihlásení alebo odhlásení načítaj nový token,
pretože sa obnovuje. Otvorenie adresy v prehliadači odošle `GET`, čo nie je
odoslanie prihlasovacích údajov.

### Roly a prvý administrátor

Rola je uložená v `users.role` (`admin`, `instructor`, `customer`) a aktivita
účtu v `users.is_active`. Novú migráciu na roly netreba. Verejná registrácia
vždy vytvára zákazníka.

Prvého administrátora vytvor v termináli v koreňovom priečinku aplikácie:

```sh
php artisan app:create-admin
```

Príkaz si vypýta meno, priezvisko, nepoužitý e-mail a dvakrát heslo (aspoň
8 znakov). Heslo zadávaš skryto; do databázy sa uloží hash cez model `User`.
Existujúci účet s rovnakým e-mailom sa neprepíše ani automaticky nepovýši.
Príkaz používa databázu z aktuálneho `.env`; lokálny účet sa neprenesie na Evu.
Administrátor sa prihlasuje cez rovnaké `POST /login` ako ostatné roly.

Middleware `CheckRole` je v `bootstrap/app.php` registrovaný ako `role`:

- `role:admin` povolí iba administrátora.
- `role:admin,instructor` povolí administrátora aj inštruktora/plavčíka.
- Neprihlásený dostane HTTP `401`, nepovolená rola HTTP `403`.
- Deaktivovaný účet dostane HTTP `403` a jeho aktuálna session sa zneplatní.
  Pri každej požiadavke na takto chránenú routu sa používa aktuálny účet z DB.
- Bez uvedenia povolených rolí middleware prístup odmietne.

`GET /admin/users` je prvá chránená funkcia: aktívny administrátor dostane
JSON zoznam používateľov, stránkovaný po 20 záznamoch (`?page=2`). Vracia iba
ID, meno, priezvisko, e-mail, rolu a aktívny stav. Zákazník ani plavčík sa
k zoznamu nedostanú ani priamym zadaním URL. Všetky routy v administrátorskej
skupine v `routes/web.php` majú automaticky `role:admin`.

### Vytvorenie plavčíka/inštruktora

Aktívny administrátor môže poslať `POST /admin/instructors`
(názov routy `admin.instructors.store`). Požiadavka používa jeho session cookie,
CSRF token a pri JavaScripte hlavičku `Accept: application/json`.

| Pole | Pravidlo |
| --- | --- |
| `first_name`, `last_name` | Povinné texty, každý najviac 100 znakov. |
| `email` | Povinný platný a unikátny e-mail, najviac 255 znakov. |
| `phone` | Nepovinný text, najviac 30 znakov. |
| `password` | Povinné heslo, aspoň 8 znakov. |
| `password_confirmation` | Musí byť zhodné s heslom. |

`StoreInstructorRequest` skontroluje vstupy a `Admin/UserController::storeInstructor`
uloží účet. Server nastaví `role=instructor` a `is_active=true`; hodnoty roly
a aktivity z formulára nepreberá. Heslo zahashuje model `User`. Administrátor
zostáva prihlásený vo svojom účte. Nový plavčík používa bežný login.

Úspech vracia HTTP `201`, správu v `message` a verejné údaje vytvoreného účtu
v `user` (bez hesla). Validácia vracia `422`, neprihlásený `401`, nepovolená
rola alebo deaktivovaný účet `403`, neplatný CSRF token `419`.
Pri duplicitnom e-maile sa existujúci účet neprepíše ani nezmení jeho rola.

Samotný formulár ešte nie je vytvorený. Návrh menu, tlačidiel a ďalších
administrátorských funkcií je v [návrhu rozhrania podľa rolí](docs/RoleUiPlan.md).
Ďalej treba doplniť úpravy používateľov a rolí, deaktiváciu a správu bazénov.
Pri ďalších chránených funkciách treba priradiť vhodné middleware;
verejný zoznam kurzov zostáva prístupný aj návštevníkom.

## Tip pre tím: vytváranie súborov cez Artisan

Laravel vie vytvoriť základ súboru a uložiť ho do správneho priečinka. Príkazy
spúšťaj v koreňovom priečinku projektu, kde je súbor `artisan`. Napríklad:

```sh
php artisan make:controller LoginController
```

Vznikne `app/Http/Controllers/LoginController.php` so základnou triedou.
Jej metódy a logiku dopíšeš sám; routu pridáš do `routes/web.php`.

Rovnako sa dajú pripraviť aj ďalšie typy súborov. Toto sú príklady podľa potreby,
nie zoznam príkazov, ktoré treba všetky spustiť:

| Príkaz | Čo vytvorí | Kam |
| --- | --- | --- |
| `php artisan make:controller LoginController` | Controller na spracovanie požiadaviek. | `app/Http/Controllers/` |
| `php artisan make:request LoginRequest` | Triedu pre validáciu a povolenie požiadavky. | `app/Http/Requests/` |
| `php artisan make:middleware CheckRole` | Middleware na kontrolu požiadavky pred controllerom. | `app/Http/Middleware/` |
| `php artisan make:model Course` | Model pre prácu s údajmi. | `app/Models/` |
| `php artisan make:migration create_courses_table` | Migráciu na definovanie zmeny databázy. | `database/migrations/` |
| `php artisan make:seeder CourseSeeder` | Triedu na naplnenie databázy údajmi. | `database/seeders/` |
| `php artisan make:test LoginTest` | Základ feature testu. | `tests/Feature/` |

Generátor pripraví kostru, nie hotovú funkciu. Pri `LoginRequest` skontroluj
metódy `authorize()` aj `rules()`; middleware treba následne zapojiť do aplikácie.
Vytvorenie migrácie ešte nemení databázu. Generovanie testu samo nenainštaluje
testovacie nástroje.

Dostupné príkazy a možnosti konkrétneho generátora zistíš takto:

```sh
php artisan list make
php artisan help make:controller
```

## Spustenie databázových testov

Testy využívajú **MySQL** (SQLite sa nepoužíva). Prihlasovacie údaje k databáze (`DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`) sa preberajú z tvojho lokálneho `.env` súboru, pričom `phpunit.xml` automaticky prepne názov databázy na `iis_test`, aby sa neprepísali vývojové dáta.

### 1. Jednorazová príprava testovacej databázy

V MySQL vytvor testovaciu databázu `iis_test` a priraď k nej práva svojmu lokálnemu DB používateľovi z `.env` (napr. cez `sudo mysql`):

```sql
CREATE DATABASE IF NOT EXISTS iis_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON iis_test.* TO '<DB_USERNAME>'@'127.0.0.1';
GRANT ALL PRIVILEGES ON iis_test.* TO '<DB_USERNAME>'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Spustenie PHPUnit testov

```sh
composer install
./vendor/bin/phpunit --configuration phpunit.xml
```

Spustenie jedného konkrétneho testovacieho súboru:

```sh
./vendor/bin/phpunit tests/Feature/DatabaseTest.php
```

## Project documents

### Inšpirácia z prezentácií

[Laravel Quickstart — ukážka ](https://github.com/laravel/quickstart-basic/blob/master/app/Http/routes.php)
je odkaz z prezentácií na inšpiráciu pri práci.

| Document | Purpose |
| --- | --- |
| [General assignment](GeneralAssignment.md) | Course requirements, implementation constraints, and submission rules. |
| [Swimming pool assignment](Kupalisko.md) | Required features and user roles for our chosen topic. |
| [Backend starting plan](BackendPlan.md) | Initial team responsibilities, implementation order, and acceptance checks. |

The assignment documents are in Czech. The implementation plan is in English and
contains proposed team decisions, separate from the assignment requirements.

## Initial team split

| Person | Primary responsibility | First deliverable |
| --- | --- | --- |
| Rucko | Backend application logic, authentication, permissions, and integration | Running application skeleton, then login and a working course enrollment flow. |
| Fifi | Relational schema, migrations, constraints, sample data, and some backend work | Agreed schema and repeatable database initialization. |
| Rastik | Pages, forms, navigation, and integration with backend data | Public course list and login/enrollment screens using agreed example data. |

These are initial ownership areas. Everyone can contribute across the application
as the project develops; coordinate changes to shared interfaces and migrations.

## Current status

The repository contains a minimal **Laravel 13 (PHP)** application with a public
course list using sample data. **Bootstrap** is planned for the frontend but is
not installed yet. Authentication, database schema, and hosting remain to be
implemented; MySQL is the assignment's default database.

## Key assignment constraints

- Use a relational database; SQLite is not allowed.
- Implement all required user roles and validate inputs on the server.
- Prevent pool admissions and course enrollments beyond capacity.
- Provide login, logout, and automatic logout after inactivity.
- Deploy a usable application early and populate it with demonstration data.

## Submission reminders

Dates and requirements below come from the [general assignment](GeneralAssignment.md).

| Item | Requirement |
| --- | --- |
| Submission deadline | 22 November 2026, 23:59. |
| Hosted application | Available through at least 13 December 2026. |
| Archive | `vas_login.zip`, maximum 5 MB; own source and data, excluding third-party libraries. |
| Database setup | SQL script or another repeatable schema initialization mechanism. |
| Documentation | Required `doc.html` template, including use-case implementation mapping and dependency versions. |
| Demonstration | Approximately five-minute narrated video, linked from the documentation. |

Markdown planning files do not replace the required `doc.html` submission.
