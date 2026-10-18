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


## Rozpracované prihlásenie a registrácia

`POST /login` a `POST /register` zatiaľ iba validujú údaje. Nevytvárajú účet ani
prihlásenú session a nepotrebujú databázu. Login a registračné views ešte nemáme.

- `app/Http/Requests/LoginRequest.php` kontroluje e-mail a vyplnené heslo.
- `app/Http/Requests/RegisterRequest.php` kontroluje meno, e-mail, heslo s aspoň
  8 znakmi a zhodu s `password_confirmation`.
- `LoginController` a `RegisterController` dostanú požiadavku až po úspešnej
  validácii a vrátia správu, že funkcia zatiaľ nie je dostupná (HTTP `503`).

Pri požiadavke s hlavičkou `Accept: application/json` vracia neúspešná validácia
HTTP `422` a chyby v poli `errors`. Webové routy naďalej vyžadujú session a CSRF
token; bez platného tokenu vrátia `419`. Otvorenie adresy v prehliadači odošle
`GET`, čo nie je odoslanie prihlasovacích údajov.

Po pripojení databázy treba doplniť kontrolu unikátnosti e-mailu, hashovanie hesla,
uloženie nového zákazníka a pri prihlásení overenie účtu a správu session.
Rolu pri registrácii nastaví backend; návštevník si nesmie zvoliť administrátora.
`CheckRole` je zatiaľ len vygenerovaná kostra a žiadne oprávnenia nekontroluje.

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
