# Futbalový e-shop

**Andrej Čepan · 5ZYI34**

Semestrálna aplikácia vo frameworku Vaííčko. Úvodná stránka a ukážkový košík používajú
spoločný layout. Stránka **Produkty** umožňuje načítať, pridať, upraviť a odstrániť produkty v databáze.
Stránka **Kategórie** poskytuje rovnaké operácie nad kategóriami a umožňuje meniť ich priradené produkty.
Prihlásenie a nákupné funkcie košíka zatiaľ nie sú implementované.

## Spustenie na tomto počítači

PHP 8.3 a MariaDB 11.4 sú pripravené lokálne mimo repozitára. Databáza, obe tabuľky aj ich prepojenie už sú vytvorené.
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
importuje v poradí [01-products.sql](docker/sql/01-products.sql) a [02-categories.sql](docker/sql/02-categories.sql).
Prvý skript vytvorí produkty, druhý kategórie a cudzí kľúč. Tabuľky sú na začiatku prázdne;
prvú kategóriu a produkt pridajte cez formuláre. Web počká, kým bude databáza pripravená.
Dáta sa uchovávajú vo volume `db_data`.

Ak už databázu máte z predchádzajúcej úlohy, nové SQL súbory sa automaticky nespustia.
Tabuľky a vzťah doplníte týmito príkazmi bez zmazania existujúcich dát:

```sh
docker compose -f docker/docker-compose.yml exec db mariadb -uvaiicko_user -pdtb456 vaiicko_db -e "source /docker-entrypoint-initdb.d/01-products.sql"
docker compose -f docker/docker-compose.yml exec db mariadb -uvaiicko_user -pdtb456 vaiicko_db -e "source /docker-entrypoint-initdb.d/02-categories.sql"
```

Zastavenie: `docker compose -f docker/docker-compose.yml down`.
Lokálna MariaDB a Docker používajú rovnaký port 3306, preto spúšťajte vždy len jeden variant.

Verejný koreň webového servera je **public**. PHP stránky otvárajte cez server, nie dvojklikom.
[Configuration.php](App/Configuration.php) používa pre lokálne PHP adresu `127.0.0.1`
a pre Apache v Dockeri názov služby `db`. Pri inom prostredí upravte databázové nastavenia v tomto súbore.

## Databázové entity a vzťah 1:N

**Jedna kategória môže obsahovať viac produktov. Produkt môže patriť najviac do jednej kategórie.**
Prepojenie je uložené v `products.categoryId`, ktorý odkazuje na `categories.id`.
Hodnota `NULL` znamená „Bez kategórie“, takže aj produkty z predchádzajúcej úlohy zostanú platné.

Tabuľka `categories` obsahuje `id` (primárny kľúč), `name` (VARCHAR 100) a `description` (VARCHAR 2000).
Tabuľka `products` obsahuje:

| Stĺpec | SQL typ | Význam |
| --- | --- | --- |
| `id` | INT UNSIGNED, AUTO_INCREMENT | Primárny kľúč |
| `name` | VARCHAR(100) | Názov produktu |
| `description` | VARCHAR(2000) | Opis produktu |
| `price` | DECIMAL(8,2) UNSIGNED | Cena v eurách |
| `stock` | INT UNSIGNED | Počet kusov na sklade |
| `categoryId` | INT UNSIGNED, NULL | Cudzí kľúč na `categories.id` |

[Product.php](App/Models/Product.php) dedí z modelu Vaííčka. Názvy vlastností zodpovedajú stĺpcom tabuľky.
Cena a počet sú v PHP uložené ako text, aby formulár vedel zachovať aj chybný vstup;
pred uložením sa skontrolujú a databáza ich uloží do číselných stĺpcov.

[Category.php](App/Models/Category.php) používa rovnaké ORM. Metóda `getProducts()` volá
`getAllRelated()` a načíta produkty kategórie. Metóda `getCategory()` v produkte používa
`getOneRelated()` na načítanie jeho kategórie.

Priradenie zmeníte dvoma spôsobmi:

- Vo formulári produktu vyberiete kategóriu alebo možnosť **Bez kategórie**.
- Vo formulári kategórie zaškrtnete produkty, ktoré do nej majú patriť.
  Vybraný produkt z inej kategórie sa presunie. Odškrtnutý produkt tejto kategórie zostane bez kategórie.
  Nevybrané produkty ostatných kategórií sa nemenia.

Kategória aj jej priradenia sa ukladajú v jednej transakcii cez ORM: pri chybe sa zmeny vrátia.
Pri odstránení kategórie cudzí kľúč s `ON DELETE SET NULL` zachová produkty a zruší iba ich priradenie.
Databáza zároveň odmietne priradenie k neexistujúcej kategórii.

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

[CategoryController.php](App/Controllers/CategoryController.php) má rovnaké akcie `index`, `form`,
`save` a `delete`. Zoznam kategórií je na `?c=category`, formulár na `?c=category&a=form`.
Kategórie v zozname zobrazujú aj názvy priradených produktov s odkazmi na ich úpravu.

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
| Kategórie a cudzí kľúč | [docker/sql/02-categories.sql](docker/sql/02-categories.sql) |
| Model kategórie a načítanie jej produktov | [App/Models/Category.php](App/Models/Category.php) |
| CRUD kategórií a zmenu prepojenia | [App/Controllers/CategoryController.php](App/Controllers/CategoryController.php) |
| Zoznam, formulár a odstránenie kategórie | [App/Views/Category/](App/Views/Category/) |
| Model produktu | [App/Models/Product.php](App/Models/Product.php) |
| CRUD operácie | [App/Controllers/ProductController.php](App/Controllers/ProductController.php) |
| Zoznam produktov | [App/Views/Product/index.view.php](App/Views/Product/index.view.php) |
| Vyhľadávanie, filtre a triedenie produktov | [public/js/products.js](public/js/products.js) |
| Formulár pridania a úpravy | [App/Views/Product/form.view.php](App/Views/Product/form.view.php) |
| Potvrdenie odstránenia | [App/Views/Product/delete.view.php](App/Views/Product/delete.view.php) |
| Úvodnú stránku a ukážku košíka | [App/Views/Home/](App/Views/Home/) |
| Spoločnú hlavičku, menu a pätičku | [App/Views/Layouts/root.layout.view.php](App/Views/Layouts/root.layout.view.php) |
| Vzhľad a mobilné zobrazenie | [public/css/style.css](public/css/style.css) |

[Framework/](Framework/) zostáva pôvodným jadrom Vaííčka. [html/](html/) obsahuje nezmenenú úlohu 4.
Pôvodný plán semestrálky je v [analýze](analyza/README.md).

## Ako si úlohu otestovať

1. V **Kategórie → Pridať kategóriu** vytvorte kategórie Lopty a Tréningové vybavenie s opisom.
2. V **Produkty → Pridať produkt** pridajte loptu a vyberte kategóriu Lopty.
3. Overte názov kategórie pri produkte aj loptu v zozname produktov kategórie.
4. Upravte názov kategórie a overte zmenu aj pri produkte.
5. Upravte Tréningové vybavenie, zaškrtnite loptu a uložte. Lopta sa presunie z pôvodnej kategórie.
6. Odškrtnite ju a uložte. Produkt zostane uložený ako Bez kategórie. Skúste ho priradiť späť vo formulári produktu.
7. Odstráňte kategóriu s produktom. Produkt musí zostať v zozname, iba jeho kategória sa zmení na Bez kategórie.
8. Skontrolujte aj pôvodnú úpravu ceny, počtu a odstránenie produktu. Obnovte stránku a overte uložené údaje.
9. Overte navigáciu na Domov a Košík. Košík je stále samostatná statická ukážka.
10. Cez F12 a Ctrl+Shift+M skúste šírku 375 px: karty aj formuláre sa musia zmestiť bez posúvania do strán.

## JavaScript: filtrovanie a triedenie produktov

Na stránke **Produkty** môžete bez obnovenia stránky:

- Hľadať v názve aj opise, bez ohľadu na veľké písmená a diakritiku. Viac slov sa vyhľadáva súčasne.
- Vybrať kategóriu alebo produkty bez kategórie a zapnúť **Iba skladom**.
- Triediť podľa názvu, ceny vzostupne/zostupne alebo pôvodného poradia (najnovšie pridané).
- Sledovať počet výsledkov a jedným tlačidlom vrátiť všetky filtre aj triedenie na začiatok.

Samostatný súbor [products.js](public/js/products.js) obsahuje triedu `ProductCatalog`.
`readProducts()` načíta údaje z HTML kariet, `bindEvents()` pripojí udalosti formulára,
`matches()` vyhodnotí filtre, `compare()` určí poradie a `update()` upraví DOM aj počet výsledkov.
`normalize()` zjednotí text pri hľadaní a `reset()` obnoví formulár.
Skript obsahuje viac než 50 riadkov vlastného kódu bez prázdnych riadkov a komentárov, nepoužíva knižnice.

Kontrolér načítava produkty a kategórie cez ORM. Pohľad pridá ovládacie prvky a údaje `data-*`
na produktové karty. JavaScript filtruje všetky produkty načítané na stránke a nemení databázu.
Pri vypnutom JavaScripte zostane viditeľný celý zoznam s pôvodnými odkazmi a filtre budú skryté.
Ak databáza neobsahuje produkty, zobrazí sa pôvodná výzva na pridanie prvého produktu.

### Ako overiť JavaScript

1. Pridajte niekoľko produktov s rôznymi cenami, kategóriami a zásobami (aspoň jeden s počtom 0).
2. Skúste vyhľadať slovo z názvu alebo opisu, napríklad `treningova` namiesto `Tréningová`.
3. Zároveň vyberte kategóriu a **Iba skladom**. Počet musí zodpovedať viditeľným kartám.
4. Vyskúšajte obe poradia ceny a názov A – Z. Ceny sa porovnávajú ako čísla.
5. Zadajte neexistujúce slovo: zobrazí sa správa o prázdnom výsledku.
6. Kliknite na **Zrušiť filtre**: vrátia sa všetky produkty aj pôvodné poradie.
7. Po filtrovaní skúste odkazy **Upraviť** a **Odstrániť**, aj úzke mobilné zobrazenie.

## Použitý framework

[Vaííčko](https://github.com/thevajko/vaiicko) 3.0.7, commit `1abe6ab1672d062277a6f86953b9f5ef0775e93e`.
Projekt používa vstavané ORM a čistý JavaScript; žiadna ďalšia knižnica nie je potrebná.
