# Futbalový e-shop

**Andrej Čepan · 5ZYI34**

Semestrálna aplikácia vo frameworku Vaííčko. Úvodná stránka a ukážkový košík používajú
spoločný layout. Stránka **Produkty** umožňuje načítať, pridať, upraviť a odstrániť produkty v databáze.
Prihlásenie a nákupné funkcie košíka zatiaľ nie sú implementované.

## Spustenie na tomto počítači

PHP 8.3 a MariaDB 11.4 sú pripravené lokálne mimo repozitára. Databáza aj tabuľka už sú vytvorené.
Vo VS Code cez **Terminal → Run Task** spustite postupne:

1. **Spustiť lokálnu databázu** – počkajte na správu `ready for connections`.
2. **Spustiť Futbalový e-shop** – otvorte **http://localhost:8000** a v menu kliknite na **Produkty**.

Ak už obe služby bežia, stačí otvoriť prehliadač. Každú zastavíte cez **Ctrl+C** v jej termináli.
Údaje zostanú uložené aj po zastavení databázy.

To isté môžete spustiť v dvoch PowerShell termináloch v koreňovom priečinku projektu:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\start-db.ps1
```

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\start.ps1
```

[start-db.ps1](start-db.ps1) používa lokálnu MariaDB z `%LOCALAPPDATA%\Programs\MariaDB\mariadb-11.4.13-winx64`.
Dáta sú v `%LOCALAPPDATA%\VAII\MariaDB`. [start.ps1](start.ps1) hľadá PHP v PATH alebo
v `%LOCALAPPDATA%\Programs\PHP\8.3`. V PHP musí byť povolené rozšírenie `pdo_mysql`.
Parameter `ExecutionPolicy` platí len pre dané spustenie.

## Spustenie cez Docker na inom počítači

Nainštalujte a spustite Docker s podporou Linux kontajnerov. V koreňovom priečinku projektu spustite:

```sh
docker compose -f docker/docker-compose.yml up -d
```

- Aplikácia: **http://localhost**
- Adminer na prezeranie databázy: **http://localhost:8080**
- Prihlásenie do Adminera: server `db`, používateľ `vaiicko_user`, heslo `dtb456`, databáza `vaiicko_db`.

Docker vytvorí databázu podľa [docker/.env](docker/.env) a pri prvom spustení s prázdnym dátovým úložiskom
importuje [docker/sql/01-products.sql](docker/sql/01-products.sql). Tabuľka je na začiatku prázdna;
prvý produkt pridajte cez formulár. Web počká, kým bude databáza pripravená.
Dáta sa uchovávajú vo volume `db_data`.

Ak už databázu máte z predchádzajúcej úlohy, nové SQL súbory sa automaticky nespustia.
Tabuľku pridáte týmto príkazom bez zmazania existujúcich dát:

```sh
docker compose -f docker/docker-compose.yml exec db mariadb -uvaiicko_user -pdtb456 vaiicko_db -e "source /docker-entrypoint-initdb.d/01-products.sql"
```

Zastavenie: `docker compose -f docker/docker-compose.yml down`.
Lokálna MariaDB a Docker používajú rovnaký port 3306, preto spúšťajte vždy len jeden variant.

Verejný koreň webového servera je **public**. PHP stránky otvárajte cez server, nie dvojklikom.
[Configuration.php](App/Configuration.php) používa pre lokálne PHP adresu `127.0.0.1`
a pre Apache v Dockeri názov služby `db`. Pri inom prostredí upravte databázové nastavenia v tomto súbore.

## Databázová entita

Tabuľka `products` má primárny kľúč a štyri ďalšie atribúty:

| Stĺpec | SQL typ | Význam |
| --- | --- | --- |
| `id` | INT UNSIGNED, AUTO_INCREMENT | Primárny kľúč |
| `name` | VARCHAR(100) | Názov produktu |
| `description` | VARCHAR(2000) | Opis produktu |
| `price` | DECIMAL(8,2) UNSIGNED | Cena v eurách |
| `stock` | INT UNSIGNED | Počet kusov na sklade |

[Product.php](App/Models/Product.php) dedí z modelu Vaííčka. Názvy vlastností zodpovedajú stĺpcom tabuľky.
Cena a počet sú v PHP uložené ako text, aby formulár vedel zachovať aj chybný vstup;
pred uložením sa skontrolujú a databáza ich uloží do číselných stĺpcov.

## Ako funguje CRUD

[ProductController.php](App/Controllers/ProductController.php) obsahuje tieto akcie:

| Akcia | Čo robí | ORM |
| --- | --- | --- |
| `index` | Načíta a zobrazí aktuálny zoznam | `Product::getAll()` |
| `form` | Zobrazí prázdny formulár alebo načíta produkt na úpravu | `new Product()` / `Product::getOne()` |
| `save` | Skontroluje formulár a pridá alebo upraví produkt | `$product->save()` |
| `delete` | Zobrazí potvrdenie, po odoslaní odstráni produkt | `$product->delete()` |

Príklad adresy zoznamu: `?c=product`. Úprava produktu: `?c=product&a=form&id=1`.
Parameter `c` určuje kontrolér, `a` akciu a `id` konkrétny produkt.

Požiadavka príde do [public/index.php](public/index.php). Framework zavolá akciu kontroléra,
ktorá načíta model a pošle údaje do pohľadu. Obsah pohľadu vloží do spoločného layoutu cez `$contentHTML`.
Po zápise alebo odstránení sa stránka presmeruje na čerstvý zoznam z databázy.

Pridanie a úprava zdieľajú jeden formulár. Ukladanie a odstránenie prebiehajú iba cez POST.
Skrytý token overuje, že bol formulár otvorený v rovnakej návšteve stránky; nejde o prihlásenie.
Kontrolujeme povinné texty, nezápornú cenu s najviac dvoma desatinnými miestami a celý počet kusov.
Texty vypisujeme cez `e(...)`, odkazy vytvára `$link->url()` a cestu k CSS `$link->asset()`.

## Kde čo upraviť

| Čo chcete zmeniť | Súbor |
| --- | --- |
| Databázovú tabuľku | [docker/sql/01-products.sql](docker/sql/01-products.sql) |
| Model produktu | [App/Models/Product.php](App/Models/Product.php) |
| CRUD operácie | [App/Controllers/ProductController.php](App/Controllers/ProductController.php) |
| Zoznam produktov | [App/Views/Product/index.view.php](App/Views/Product/index.view.php) |
| Formulár pridania a úpravy | [App/Views/Product/form.view.php](App/Views/Product/form.view.php) |
| Potvrdenie odstránenia | [App/Views/Product/delete.view.php](App/Views/Product/delete.view.php) |
| Úvodnú stránku a ukážku košíka | [App/Views/Home/](App/Views/Home/) |
| Spoločnú hlavičku, menu a pätičku | [App/Views/Layouts/root.layout.view.php](App/Views/Layouts/root.layout.view.php) |
| Vzhľad a mobilné zobrazenie | [public/css/style.css](public/css/style.css) |

[Framework/](Framework/) zostáva pôvodným jadrom Vaííčka. [html/](html/) obsahuje nezmenenú úlohu 4.
Pôvodný plán semestrálky je v [analýze](analyza/README.md).

## Ako si úlohu otestovať

1. Otvorte **Produkty → Pridať produkt** a vyplňte napríklad: Lopta, Tréningová lopta, 25,50 €, 8 kusov.
2. Uložte formulár. Produkt musí byť v zozname aj po obnovení stránky.
3. Kliknite na **Upraviť**, zmeňte cenu a počet kusov, uložte a overte nové údaje.
4. Kliknite na **Odstrániť**. Najprv skúste **Zrušiť**, potom odstránenie potvrďte.
5. Overte navigáciu na Domov a Košík. Košík je stále samostatná statická ukážka.
6. Cez F12 a Ctrl+Shift+M skúste šírku 375 px: karty aj formuláre sa musia zmestiť bez posúvania do strán.

## Použitý framework

[Vaííčko](https://github.com/thevajko/vaiicko) 3.0.7, commit `1abe6ab1672d062277a6f86953b9f5ef0775e93e`.
Projekt používa vstavané ORM; žiadna ďalšia knižnica ani JavaScript nie sú potrebné.
