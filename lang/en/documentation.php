<?php

return [
    'title' => 'Documentation',
    'heading' => 'Application Documentation',
    'lead' => 'Student Servis is a web application for managing student obligations — subjects, homework assignments, and deadlines. This document explains the code structure, architecture, database design, and how each part of the system works.',
    'back' => 'Back to application',
    'toc_title' => 'Table of Contents',
    'footer' => 'Student Servis — Documentation',

    'toc' => [
        ['id' => 'overview', 'label' => 'Overview & Features'],
        ['id' => 'tech-stack', 'label' => 'Technology Stack'],
        ['id' => 'architecture', 'label' => 'Architecture (MVC)'],
        ['id' => 'request-flow', 'label' => 'Request Flow'],
        ['id' => 'project-structure', 'label' => 'Project Structure'],
        ['id' => 'database', 'label' => 'Database Design (3NF)'],
        ['id' => 'routes', 'label' => 'Routes & Middleware'],
        ['id' => 'controllers', 'label' => 'Controllers'],
        ['id' => 'models', 'label' => 'Models & Relationships'],
        ['id' => 'views', 'label' => 'Views (Blade Templates)'],
        ['id' => 'auth', 'label' => 'Authentication & Authorization'],
        ['id' => 'localization', 'label' => 'Localization (EN / BS)'],
        ['id' => 'frontend', 'label' => 'Frontend (CSS & JavaScript)'],
        ['id' => 'setup', 'label' => 'Setup & Running'],
    ],

    'overview' => [
        'title' => '1. Overview & Features',
        'intro' => '<strong>Student Servis</strong> (Student Obligation Management System) was built for the course <em>Analiza i razvoj informacionog sistema</em>. It allows registered students to:',
        'features' => [
            '<strong>Register and log in</strong> — secure account management with hashed passwords',
            '<strong>Manage subjects</strong> — create, edit, and delete course/subject records',
            '<strong>Track assignments</strong> — add homework with title, description, due date, and status',
            '<strong>View obligations by date</strong> — calendar-style overview of deadlines for any day',
            '<strong>Switch language</strong> — UI labels in English or Bosnian (user-entered content is never translated)',
        ],
        'note' => '<strong>Important:</strong> Only system labels (buttons, headings, messages) are translated. Data entered by the user (subject names, assignment titles, descriptions) is stored and displayed exactly as entered.',
    ],

    'tech_stack' => [
        'title' => '2. Technology Stack',
        'table' => [
            'headers' => ['Layer', 'Technology', 'Role'],
            'rows' => [
                ['Backend framework', 'Laravel 13', 'Routing, MVC, ORM (Eloquent), authentication, validation'],
                ['Database', 'MySQL', 'Persistent storage in 3rd Normal Form'],
                ['Templates', 'Blade', 'Server-side HTML rendering with layout inheritance'],
                ['Styling', 'Custom CSS', 'public/css/app.css — no CSS framework'],
                ['Client scripts', 'Vanilla JS', 'public/js/app.js — alerts, form validation'],
                ['Localization', 'Laravel lang files', 'lang/en/ and lang/bs/'],
            ],
        ],
    ],

    'architecture' => [
        'title' => '3. Architecture (MVC)',
        'intro' => 'The application follows the <strong>Model–View–Controller (MVC)</strong> pattern provided by Laravel:',
        'table' => [
            'headers' => ['Component', 'Location', 'Responsibility'],
            'rows' => [
                ['<strong>Model</strong>', 'app/Models/', 'Represents database tables, defines relationships, handles data logic'],
                ['<strong>View</strong>', 'resources/views/', 'Blade templates that render HTML sent to the browser'],
                ['<strong>Controller</strong>', 'app/Http/Controllers/', 'Receives HTTP requests, validates input, calls models, returns views'],
            ],
        ],
        'layers_title' => 'Additional layers',
        'layers' => [
            '<strong>Routes</strong> (routes/web.php) — map URLs to controller methods',
            '<strong>Middleware</strong> (app/Http/Middleware/) — run before controllers (locale, auth)',
            '<strong>Migrations</strong> (database/migrations/) — version-controlled database schema',
            '<strong>Language files</strong> (lang/) — UI string translations',
        ],
    ],

    'request_flow' => [
        'title' => '4. Request Flow',
        'intro' => 'Every page request follows this path:',
        'diagram' => "Browser → public/index.php → Laravel Bootstrap\n       → Middleware (SetLocale, Auth)\n       → Router (routes/web.php)\n       → Controller method\n       → Model (Eloquent query)\n       → Blade View\n       → HTML Response → Browser",
        'example_title' => 'Example: viewing assignments list',
        'steps' => [
            'User visits GET /assignments',
            'auth middleware verifies the user is logged in',
            'SetLocale middleware sets language from session',
            'Router calls AssignmentController@index',
            'Controller queries assignments belonging to the current user via Eloquent',
            'Controller returns assignments.index Blade view with data',
            'Blade renders HTML using the layouts.app layout',
        ],
    ],

    'project_structure' => [
        'title' => '5. Project Structure',
    ],

    'database' => [
        'title' => '6. Database Design (3rd Normal Form)',
        'intro' => 'The database follows <strong>3NF</strong> to eliminate redundancy and update anomalies.',
        'diagram' => "users (1) ──────< subjects (1) ──────< assignments\n  │                    │                      │\n  id                   id                     id\n  name                 user_id (FK)           subject_id (FK)\n  email                name                   title\n  password             code                   description\n                       description            due_date\n                                              status",
        'users_title' => 'Table: users',
        'users_desc' => 'Stores student accounts. All attributes depend only on id (3NF satisfied).',
        'subjects_title' => 'Table: subjects',
        'subjects_desc' => 'Course records owned by a user. Subject data depends on id, not transitively on user_id.',
        'assignments_title' => 'Table: assignments',
        'assignments_desc' => 'Homework/deadlines. No subject name is duplicated — only subject_id foreign key (3NF).',
        'cascade_title' => 'Cascade deletes',
        'cascade' => [
            'Deleting a <strong>user</strong> → deletes all their subjects → deletes all related assignments',
            'Deleting a <strong>subject</strong> → deletes all its assignments',
        ],
        'col_headers' => ['Column', 'Type', 'Description'],
        'users_cols' => [
            ['id', 'BIGINT PK', 'Auto-increment primary key'],
            ['name', 'VARCHAR(255)', 'Full name'],
            ['email', 'VARCHAR(255) UNIQUE', 'Login email'],
            ['password', 'VARCHAR(255)', 'Bcrypt-hashed password'],
        ],
        'subjects_cols' => [
            ['id', 'BIGINT PK', 'Primary key'],
            ['user_id', 'BIGINT FK → users', 'Owner of the subject'],
            ['name', 'VARCHAR(255)', 'Subject name (user-entered)'],
            ['code', 'VARCHAR(20)', 'Optional code, e.g. CS101'],
            ['description', 'TEXT', 'Optional description'],
        ],
        'assignments_cols' => [
            ['id', 'BIGINT PK', 'Primary key'],
            ['subject_id', 'BIGINT FK → subjects', 'Parent subject'],
            ['title', 'VARCHAR(255)', 'Assignment title (user-entered)'],
            ['description', 'TEXT', 'Optional details'],
            ['due_date', 'DATE', 'Deadline date'],
            ['status', 'VARCHAR(20)', 'pending or completed'],
        ],
    ],

    'routes' => [
        'title' => '7. Routes & Middleware',
        'intro' => 'All routes are defined in routes/web.php.',
        'table_headers' => ['Method', 'URI', 'Controller', 'Access'],
        'table_rows' => [
            ['GET', '/', 'HomeController@index', 'Public'],
            ['GET', '/register', 'AuthController@showRegister', 'Guest only'],
            ['POST', '/register', 'AuthController@register', 'Guest only'],
            ['GET', '/login', 'AuthController@showLogin', 'Guest only'],
            ['POST', '/login', 'AuthController@login', 'Guest only'],
            ['POST', '/logout', 'AuthController@logout', 'Authenticated'],
            ['GET', '/dashboard', 'DashboardController@index', 'Authenticated'],
            ['GET/POST/PUT/DELETE', '/subjects', 'SubjectController (resource)', 'Authenticated'],
            ['GET/POST/PUT/DELETE', '/assignments', 'AssignmentController (resource)', 'Authenticated'],
            ['GET', '/obligations', 'ObligationController@index', 'Authenticated'],
            ['GET', '/documentation', 'DocumentationController@index', 'Public'],
            ['GET', '/locale/{locale}', 'LocaleController@switch', 'Public'],
        ],
        'middleware_title' => 'Middleware',
        'middleware' => [
            '<strong>guest</strong> — only for non-authenticated users (login, register)',
            '<strong>auth</strong> — requires logged-in user (dashboard, CRUD pages)',
            '<strong>SetLocale</strong> — reads session(\'locale\') and sets app language (en/bs)',
        ],
    ],

    'controllers' => [
        'title' => '8. Controllers',
        'table_headers' => ['Controller', 'Methods', 'Purpose'],
        'table_rows' => [
            ['AuthController', 'showRegister, register, showLogin, login, logout', 'User registration, authentication, session management'],
            ['HomeController', 'index', 'Landing page; redirects to dashboard if logged in'],
            ['DashboardController', 'index', 'Overview: subject count, pending assignments, upcoming deadlines'],
            ['SubjectController', 'index, create, store, edit, update, destroy', 'Full CRUD for subjects (resource controller)'],
            ['AssignmentController', 'index, create, store, edit, update, destroy', 'Full CRUD for homework assignments'],
            ['ObligationController', 'index', 'Filter assignments by selected date; sidebar with all dates'],
            ['LocaleController', 'switch', 'Stores locale in session and redirects back'],
            ['DocumentationController', 'index', 'Renders this documentation page'],
        ],
        'validation_title' => 'Validation',
        'validation_desc' => 'Each controller validates input using Laravel\'s $request->validate() before saving. Example from SubjectController:',
    ],

    'models' => [
        'title' => '9. Models & Relationships',
        'diagram' => "User ──hasMany──> Subject ──hasMany──> Assignment\n                      belongsTo              belongsTo",
        'table_headers' => ['Model', 'Table', 'Relationships'],
        'table_rows' => [
            ['User', 'users', 'hasMany → Subject'],
            ['Subject', 'subjects', 'belongsTo → User; hasMany → Assignment'],
            ['Assignment', 'assignments', 'belongsTo → Subject; method isOverdue()'],
        ],
        'constants_title' => 'Assignment status constants',
        'overdue_desc' => 'The isOverdue() method returns true when status is pending and due date is in the past.',
    ],

    'views' => [
        'title' => '10. Views (Blade Templates)',
        'intro' => 'All pages extend the master layout layouts/app.blade.php which provides:',
        'layout_features' => [
            'Header with logo, navigation, language switcher (EN | BS), user menu',
            'Flash message area (success / error alerts)',
            'Footer',
            'CSS and JS includes',
        ],
        'table_headers' => ['View', 'Page'],
        'table_rows' => [
            ['home.blade.php', 'Landing page with feature overview'],
            ['auth/login.blade.php', 'Login form'],
            ['auth/register.blade.php', 'Registration form'],
            ['dashboard.blade.php', 'Stats and upcoming deadlines table'],
            ['subjects/index, create, edit', 'Subject list (cards) and forms'],
            ['assignments/index, create, edit', 'Assignment table and forms'],
            ['obligations/index.blade.php', 'Date picker + obligations for selected day'],
            ['documentation.blade.php', 'This documentation page'],
        ],
        'i18n_note' => 'UI strings use {{ __(\'messages.key\') }} — never hardcoded in views.',
    ],

    'auth' => [
        'title' => '11. Authentication & Authorization',
        'auth_title' => 'Authentication',
        'auth_items' => [
            'Laravel\'s built-in session-based authentication (Auth facade)',
            'Passwords hashed with bcrypt on registration',
            'Sessions stored in database (sessions table)',
            'CSRF protection on all forms via @csrf directive',
        ],
        'authz_title' => 'Authorization (data isolation)',
        'authz_desc' => 'Each user can only access their own data. Controllers enforce this:',
    ],

    'localization' => [
        'title' => '12. Localization (EN / BS)',
        'intro' => 'UI supports English and Bosnian. User-entered content is never translated.',
        'table_headers' => ['File', 'Content'],
        'table_rows' => [
            ['lang/en/messages.php', 'All English UI labels, buttons, flash messages'],
            ['lang/bs/messages.php', 'Bosnian translations of the same keys'],
            ['lang/en/documentation.php', 'English documentation content'],
            ['lang/bs/documentation.php', 'Bosnian documentation content'],
            ['lang/bs/validation.php', 'Bosnian validation error messages'],
        ],
        'how_title' => 'How switching works',
        'how_steps' => [
            'User clicks EN or BS in the header',
            'GET /locale/{locale} → LocaleController stores choice in session',
            'SetLocale middleware reads session on every request',
            'Blade renders translated strings; Carbon formats dates in selected locale',
        ],
    ],

    'frontend' => [
        'title' => '13. Frontend (CSS & JavaScript)',
        'css_title' => 'CSS — public/css/app.css',
        'css_items' => [
            'CSS custom properties (variables) for colors, spacing, shadows',
            'Responsive layout with CSS Grid and Flexbox',
            'Components: cards, tables, forms, badges, alerts, stats grid',
            'Mobile-friendly header and obligations layout',
        ],
        'js_title' => 'JavaScript — public/js/app.js',
        'js_items' => [
            '<strong>Auto-dismiss alerts</strong> — success messages fade out after 5 seconds',
            '<strong>Form validation</strong> — highlights empty required fields on submit',
            '<strong>Date picker</strong> — obligations page auto-submits on date change (inline script)',
        ],
    ],

    'setup' => [
        'title' => '14. Setup & Running',
        'requirements_title' => 'Requirements',
        'requirements' => 'PHP 8.2+, Composer, MySQL 8.0+',
        'install_title' => 'Installation steps',
        'dbeaver_title' => 'DBeaver connection',
        'dbeaver_headers' => ['Field', 'Value'],
        'dbeaver_rows' => [
            ['Host', '127.0.0.1'],
            ['Port', '3306'],
            ['Database', 'student_servis'],
            ['Username', 'root'],
        ],
    ],
];
