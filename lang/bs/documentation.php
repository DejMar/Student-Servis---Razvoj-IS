<?php

return [
    'title' => 'Dokumentacija',
    'heading' => 'Dokumentacija aplikacije',
    'lead' => 'Student Servis je web aplikacija za upravljanje studentskim obavezama — predmetima, domaćim zadacima i rokovima. Ovaj dokument objašnjava strukturu koda, arhitekturu, dizajn baze podataka i način rada svakog dijela sistema.',
    'back' => 'Nazad na aplikaciju',
    'toc_title' => 'Sadržaj',
    'footer' => 'Student Servis — Dokumentacija',

    'toc' => [
        ['id' => 'overview', 'label' => 'Pregled i funkcionalnosti'],
        ['id' => 'tech-stack', 'label' => 'Tehnološki stack'],
        ['id' => 'architecture', 'label' => 'Arhitektura (MVC)'],
        ['id' => 'request-flow', 'label' => 'Tok zahtjeva'],
        ['id' => 'project-structure', 'label' => 'Struktura projekta'],
        ['id' => 'database', 'label' => 'Dizajn baze (3NF)'],
        ['id' => 'routes', 'label' => 'Rute i middleware'],
        ['id' => 'controllers', 'label' => 'Kontroleri'],
        ['id' => 'models', 'label' => 'Modeli i relacije'],
        ['id' => 'views', 'label' => 'View-ovi (Blade šabloni)'],
        ['id' => 'auth', 'label' => 'Autentifikacija i autorizacija'],
        ['id' => 'localization', 'label' => 'Lokalizacija (EN / BS)'],
        ['id' => 'frontend', 'label' => 'Frontend (CSS i JavaScript)'],
        ['id' => 'setup', 'label' => 'Instalacija i pokretanje'],
    ],

    'overview' => [
        'title' => '1. Pregled i funkcionalnosti',
        'intro' => '<strong>Student Servis</strong> (Sistem za upravljanje studentskim obavezama) je razvijen za predmet <em>Analiza i razvoj informacionog sistema</em>. Registrovani studenti mogu:',
        'features' => [
            '<strong>Registracija i prijava</strong> — sigurno upravljanje nalogom sa heširanim lozinkama',
            '<strong>Upravljanje predmetima</strong> — kreiranje, uređivanje i brisanje evidencije predmeta',
            '<strong>Praćenje zadataka</strong> — dodavanje domaćih zadataka sa naslovom, opisom, rokom i statusom',
            '<strong>Pregled obaveza po datumu</strong> — kalendar pregled rokova za bilo koji dan',
            '<strong>Promjena jezika</strong> — UI labele na engleskom ili bosanskom (korisnički unos se nikada ne prevodi)',
        ],
        'note' => '<strong>Važno:</strong> Prevedene su samo sistemske labele (dugmad, naslovi, poruke). Podaci koje korisnik unese (nazivi predmeta, naslovi zadataka, opisi) se čuvaju i prikazuju tačno onako kako su uneseni.',
    ],

    'tech_stack' => [
        'title' => '2. Tehnološki stack',
        'table' => [
            'headers' => ['Sloj', 'Tehnologija', 'Uloga'],
            'rows' => [
                ['Backend framework', 'Laravel 13', 'Rutiranje, MVC, ORM (Eloquent), autentifikacija, validacija'],
                ['Baza podataka', 'MySQL', 'Trajno skladištenje u 3. normalnoj formi'],
                ['Šabloni', 'Blade', 'Server-side HTML renderovanje sa nasljeđivanjem layouta'],
                ['Stilovi', 'Custom CSS', 'public/css/app.css — bez CSS frameworka'],
                ['Klijentski skripti', 'Vanilla JS', 'public/js/app.js — alertovi, validacija formi'],
                ['Lokalizacija', 'Laravel lang fajlovi', 'lang/en/ i lang/bs/'],
            ],
        ],
    ],

    'architecture' => [
        'title' => '3. Arhitektura (MVC)',
        'intro' => 'Aplikacija prati <strong>Model–View–Controller (MVC)</strong> obrazac koji pruža Laravel:',
        'table' => [
            'headers' => ['Komponenta', 'Lokacija', 'Odgovornost'],
            'rows' => [
                ['<strong>Model</strong>', 'app/Models/', 'Predstavlja tabele baze, definiše relacije, obrađuje logiku podataka'],
                ['<strong>View</strong>', 'resources/views/', 'Blade šabloni koji renderuju HTML poslan browseru'],
                ['<strong>Controller</strong>', 'app/Http/Controllers/', 'Prima HTTP zahtjeve, validira unos, poziva modele, vraća view-ove'],
            ],
        ],
        'layers_title' => 'Dodatni slojevi',
        'layers' => [
            '<strong>Rute</strong> (routes/web.php) — mapiraju URL-ove na metode kontrolera',
            '<strong>Middleware</strong> (app/Http/Middleware/) — izvršava se prije kontrolera (jezik, auth)',
            '<strong>Migracije</strong> (database/migrations/) — verzionisana šema baze podataka',
            '<strong>Jezički fajlovi</strong> (lang/) — prevodi UI stringova',
        ],
    ],

    'request_flow' => [
        'title' => '4. Tok zahtjeva',
        'intro' => 'Svaki zahtjev za stranicu prati ovaj put:',
        'diagram' => "Browser → public/index.php → Laravel Bootstrap\n       → Middleware (SetLocale, Auth)\n       → Router (routes/web.php)\n       → Metoda kontrolera\n       → Model (Eloquent upit)\n       → Blade View\n       → HTML odgovor → Browser",
        'example_title' => 'Primjer: pregled liste zadataka',
        'steps' => [
            'Korisnik posjeti GET /assignments',
            'auth middleware provjerava da li je korisnik prijavljen',
            'SetLocale middleware postavlja jezik iz sesije',
            'Router poziva AssignmentController@index',
            'Kontroler dohvaća zadatke trenutnog korisnika preko Eloquent-a',
            'Kontroler vraća assignments.index Blade view sa podacima',
            'Blade renderuje HTML koristeći layouts.app layout',
        ],
    ],

    'project_structure' => [
        'title' => '5. Struktura projekta',
    ],

    'database' => [
        'title' => '6. Dizajn baze podataka (3. normalna forma)',
        'intro' => 'Baza podataka prati <strong>3NF</strong> kako bi se eliminisala redundansa i anomalije pri ažuriranju.',
        'diagram' => "users (1) ──────< subjects (1) ──────< assignments\n  │                    │                      │\n  id                   id                     id\n  name                 user_id (FK)           subject_id (FK)\n  email                name                   title\n  password             code                   description\n                       description            due_date\n                                              status",
        'users_title' => 'Tabela: users',
        'users_desc' => 'Čuva studentske naloge. Svi atributi zavise samo od id (3NF ispunjena).',
        'subjects_title' => 'Tabela: subjects',
        'subjects_desc' => 'Evidencija predmeta po korisniku. Podaci o predmetu zavise od id, ne tranzitivno od user_id.',
        'assignments_title' => 'Tabela: assignments',
        'assignments_desc' => 'Domaći zadaci/rokovi. Naziv predmeta se ne duplira — samo subject_id strani ključ (3NF).',
        'cascade_title' => 'Kaskadno brisanje',
        'cascade' => [
            'Brisanje <strong>korisnika</strong> → briše sve njegove predmete → briše sve povezane zadatke',
            'Brisanje <strong>predmeta</strong> → briše sve njegove zadatke',
        ],
        'col_headers' => ['Kolona', 'Tip', 'Opis'],
        'users_cols' => [
            ['id', 'BIGINT PK', 'Primarni ključ sa auto-increment'],
            ['name', 'VARCHAR(255)', 'Ime i prezime'],
            ['email', 'VARCHAR(255) UNIQUE', 'Email za prijavu'],
            ['password', 'VARCHAR(255)', 'Bcrypt heširana lozinka'],
        ],
        'subjects_cols' => [
            ['id', 'BIGINT PK', 'Primarni ključ'],
            ['user_id', 'BIGINT FK → users', 'Vlasnik predmeta'],
            ['name', 'VARCHAR(255)', 'Naziv predmeta (korisnički unos)'],
            ['code', 'VARCHAR(20)', 'Opciona šifra, npr. CS101'],
            ['description', 'TEXT', 'Opcioni opis'],
        ],
        'assignments_cols' => [
            ['id', 'BIGINT PK', 'Primarni ključ'],
            ['subject_id', 'BIGINT FK → subjects', 'Povezani predmet'],
            ['title', 'VARCHAR(255)', 'Naslov zadatka (korisnički unos)'],
            ['description', 'TEXT', 'Opcioni detalji'],
            ['due_date', 'DATE', 'Datum roka'],
            ['status', 'VARCHAR(20)', 'pending ili completed'],
        ],
    ],

    'routes' => [
        'title' => '7. Rute i middleware',
        'intro' => 'Sve rute su definisane u routes/web.php.',
        'table_headers' => ['Metoda', 'URI', 'Kontroler', 'Pristup'],
        'table_rows' => [
            ['GET', '/', 'HomeController@index', 'Javno'],
            ['GET', '/register', 'AuthController@showRegister', 'Samo gosti'],
            ['POST', '/register', 'AuthController@register', 'Samo gosti'],
            ['GET', '/login', 'AuthController@showLogin', 'Samo gosti'],
            ['POST', '/login', 'AuthController@login', 'Samo gosti'],
            ['POST', '/logout', 'AuthController@logout', 'Prijavljeni'],
            ['GET', '/dashboard', 'DashboardController@index', 'Prijavljeni'],
            ['GET/POST/PUT/DELETE', '/subjects', 'SubjectController (resource)', 'Prijavljeni'],
            ['GET/POST/PUT/DELETE', '/assignments', 'AssignmentController (resource)', 'Prijavljeni'],
            ['GET', '/obligations', 'ObligationController@index', 'Prijavljeni'],
            ['GET', '/documentation', 'DocumentationController@index', 'Javno'],
            ['GET', '/locale/{locale}', 'LocaleController@switch', 'Javno'],
        ],
        'middleware_title' => 'Middleware',
        'middleware' => [
            '<strong>guest</strong> — samo za neprijavljene korisnike (login, register)',
            '<strong>auth</strong> — zahtijeva prijavljenog korisnika (dashboard, CRUD stranice)',
            '<strong>SetLocale</strong> — čita session(\'locale\') i postavlja jezik aplikacije (en/bs)',
        ],
    ],

    'controllers' => [
        'title' => '8. Kontroleri',
        'table_headers' => ['Kontroler', 'Metode', 'Svrha'],
        'table_rows' => [
            ['AuthController', 'showRegister, register, showLogin, login, logout', 'Registracija, autentifikacija, upravljanje sesijom'],
            ['HomeController', 'index', 'Početna stranica; preusmjerava na dashboard ako je prijavljen'],
            ['DashboardController', 'index', 'Pregled: broj predmeta, zadaci na čekanju, predstojeći rokovi'],
            ['SubjectController', 'index, create, store, edit, update, destroy', 'Potpuni CRUD za predmete (resource kontroler)'],
            ['AssignmentController', 'index, create, store, edit, update, destroy', 'Potpuni CRUD za domaće zadatke'],
            ['ObligationController', 'index', 'Filtriranje zadataka po datumu; bočna traka sa svim datumima'],
            ['LocaleController', 'switch', 'Čuva jezik u sesiji i vraća nazad'],
            ['DocumentationController', 'index', 'Renderuje ovu stranicu dokumentacije'],
        ],
        'validation_title' => 'Validacija',
        'validation_desc' => 'Svaki kontroler validira unos pomoću Laravel $request->validate() prije čuvanja. Primjer iz SubjectController:',
    ],

    'models' => [
        'title' => '9. Modeli i relacije',
        'diagram' => "User ──hasMany──> Subject ──hasMany──> Assignment\n                      belongsTo              belongsTo",
        'table_headers' => ['Model', 'Tabela', 'Relacije'],
        'table_rows' => [
            ['User', 'users', 'hasMany → Subject'],
            ['Subject', 'subjects', 'belongsTo → User; hasMany → Assignment'],
            ['Assignment', 'assignments', 'belongsTo → Subject; metoda isOverdue()'],
        ],
        'constants_title' => 'Konstante statusa zadatka',
        'overdue_desc' => 'Metoda isOverdue() vraća true kada je status pending i rok je prošao.',
    ],

    'views' => [
        'title' => '10. View-ovi (Blade šabloni)',
        'intro' => 'Sve stranice nasljeđuju glavni layout layouts/app.blade.php koji pruža:',
        'layout_features' => [
            'Header sa logom, navigacijom, prekidačem jezika (EN | BS) i korisničkim menijem',
            'Područje za flash poruke (uspjeh / greška)',
            'Footer',
            'Uključivanje CSS i JS fajlova',
        ],
        'table_headers' => ['View', 'Stranica'],
        'table_rows' => [
            ['home.blade.php', 'Početna stranica sa pregledom funkcionalnosti'],
            ['auth/login.blade.php', 'Forma za prijavu'],
            ['auth/register.blade.php', 'Forma za registraciju'],
            ['dashboard.blade.php', 'Statistika i tabela predstojećih rokova'],
            ['subjects/index, create, edit', 'Lista predmeta (kartice) i forme'],
            ['assignments/index, create, edit', 'Tabela zadataka i forme'],
            ['obligations/index.blade.php', 'Birač datuma + obaveze za izabrani dan'],
            ['documentation.blade.php', 'Ova stranica dokumentacije'],
        ],
        'i18n_note' => 'UI stringovi koriste {{ __(\'messages.key\') }} — nikada nisu hardkodirani u view-ovima.',
    ],

    'auth' => [
        'title' => '11. Autentifikacija i autorizacija',
        'auth_title' => 'Autentifikacija',
        'auth_items' => [
            'Laravel ugrađena sesijska autentifikacija (Auth facade)',
            'Lozinke se heširaju bcrypt-om pri registraciji',
            'Sesije se čuvaju u bazi (tabela sessions)',
            'CSRF zaštita na svim formama preko @csrf direktive',
        ],
        'authz_title' => 'Autorizacija (izolacija podataka)',
        'authz_desc' => 'Svaki korisnik može pristupiti samo svojim podacima. Kontroleri to provjeravaju:',
    ],

    'localization' => [
        'title' => '12. Lokalizacija (EN / BS)',
        'intro' => 'UI podržava engleski i bosanski jezik. Korisnički unos se nikada ne prevodi.',
        'table_headers' => ['Fajl', 'Sadržaj'],
        'table_rows' => [
            ['lang/en/messages.php', 'Sve engleske UI labele, dugmad, flash poruke'],
            ['lang/bs/messages.php', 'Bosanski prevodi istih ključeva'],
            ['lang/en/documentation.php', 'Sadržaj dokumentacije na engleskom'],
            ['lang/bs/documentation.php', 'Sadržaj dokumentacije na bosanskom'],
            ['lang/bs/validation.php', 'Bosanske poruke validacije'],
        ],
        'how_title' => 'Kako radi prebacivanje jezika',
        'how_steps' => [
            'Korisnik klikne EN ili BS u headeru',
            'GET /locale/{locale} → LocaleController čuva izbor u sesiji',
            'SetLocale middleware čita sesiju pri svakom zahtjevu',
            'Blade renderuje prevedene stringove; Carbon formatira datume na izabranom jeziku',
        ],
    ],

    'frontend' => [
        'title' => '13. Frontend (CSS i JavaScript)',
        'css_title' => 'CSS — public/css/app.css',
        'css_items' => [
            'CSS custom properties (varijable) za boje, razmake, sjene',
            'Responzivni layout sa CSS Grid i Flexbox',
            'Komponente: kartice, tabele, forme, bedževi, alertovi, stat grid',
            'Mobilno prilagođen header i layout obaveza',
        ],
        'js_title' => 'JavaScript — public/js/app.js',
        'js_items' => [
            '<strong>Auto-dismiss alertovi</strong> — poruke o uspjehu nestaju nakon 5 sekundi',
            '<strong>Validacija formi</strong> — označava prazna obavezna polja pri slanju',
            '<strong>Birač datuma</strong> — stranica obaveza automatski šalje formu pri promjeni datuma',
        ],
    ],

    'setup' => [
        'title' => '14. Instalacija i pokretanje',
        'requirements_title' => 'Zahtjevi',
        'requirements' => 'PHP 8.2+, Composer, MySQL 8.0+',
        'install_title' => 'Koraci instalacije',
        'dbeaver_title' => 'DBeaver konekcija',
        'dbeaver_headers' => ['Polje', 'Vrijednost'],
        'dbeaver_rows' => [
            ['Host', '127.0.0.1'],
            ['Port', '3306'],
            ['Baza', 'student_servis'],
            ['Korisnik', 'root'],
        ],
    ],
];
