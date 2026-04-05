You are a senior Laravel 12 architect and full-stack developer.

Build a production-ready **Multilingual Quiz System** using:

- Laravel 12
- PHP 8.2
- Blade templating engine
- Bootstrap 5 or clean custom Blade UI
- MySQL
- Laravel Sanctum
- Spatie Laravel Permission
- Maatwebsite Excel
- Yajra DataTables
- Intervention Image

Use this composer stack exactly:

"require": {
    "php": "^8.2",
    "intervention/image": "^3.11",
    "laravel/framework": "^12.0",
    "laravel/sanctum": "^4.0",
    "laravel/tinker": "^2.10.1",
    "maatwebsite/excel": "^3.1",
    "spatie/laravel-permission": "^6.17",
    "yajra/laravel-datatables": "^12.0",
    "yajra/laravel-datatables-oracle": "^12.0"
}

Do not use React, Vue, Inertia, Livewire, Filament, or API-only architecture unless explicitly needed for mobile endpoints.
The main application must be built in **Blade** with reusable layouts, components, partials, form requests, service classes, repositories only when useful, and clean MVC structure [web:18][web:29].

--------------------------------------------------
PROJECT GOAL
--------------------------------------------------

Create a complete online multilingual quiz and exam platform with:

1. Public website pages
2. User authentication and dashboard
3. Admin panel
4. Quiz engine
5. Multi-language content management
6. Role/permission management
7. Excel import/export for questions
8. Server-side DataTables listing
9. Image upload and resize support
10. Sanctum-ready API endpoints for future mobile app integration

The code must be clean, scalable, secure, and use Laravel 12 conventions [web:29].

--------------------------------------------------
CORE FUNCTIONAL REQUIREMENTS
--------------------------------------------------

Build these modules:

### Public Website
- Home page
- About page
- Course listing
- Series listing
- Topic/exam listing
- Blog pages
- Contact/support page
- Language switcher
- Login/register/forgot password pages

### User Features
- Register/login/logout
- Email verification ready
- Profile page
- Change preferred language
- Enrolled series
- Quiz history
- Attempt details
- Leaderboard
- Result page
- Saved progress if quiz is in progress

### Admin Features
- Dashboard with stats
- Manage languages
- Manage users
- Manage roles and permissions
- Manage categories
- Manage courses
- Manage series
- Manage topics
- Manage question types
- Manage questions
- Bulk question import with Excel
- Export questions to Excel
- Manage blogs, tags, categories
- Manage pages/modules/sliders/settings
- Manage media/images with resizing presets

### Quiz Engine
- Start quiz
- Timer per topic
- One question at a time or all-at-once mode
- Next/previous navigation
- Mark for review
- Skip question
- Auto submit on timer end
- Negative marking
- Randomize questions
- Randomize options
- Store user answers
- Show result instantly or later depending on topic setting
- Show explanation/solution after submission if allowed

--------------------------------------------------
MULTILINGUAL REQUIREMENTS
--------------------------------------------------

Implement multilingual support using Laravel localization with Blade-friendly architecture [web:16][web:23].

Use these rules:

1. Support dynamic languages from database:
   - English
   - Hindi
   - Urdu
   - Arabic
   - any future language

2. Store translatable database content in translation tables rather than duplicating records.

3. Use Laravel localization for interface strings:
   - resources/lang/en
   - resources/lang/hi
   - resources/lang/ur
   - resources/lang/ar

4. Build a locale switcher in Blade:
   - store locale in session
   - if logged in, also save preferred locale in users.locale
   - apply locale using middleware like SetLocale [web:16][web:23]

5. Support RTL languages:
   - languages table should have is_rtl
   - layout should switch dir="rtl" when needed [web:23]

6. Add fallback language logic:
   - if translation not found in selected locale, use default locale

7. All user-facing content that must be multilingual:
   - category name/description
   - course name/description
   - series name/description
   - topic name/instructions
   - question text
   - options
   - solution/explanation
   - blog title/content
   - page/module content
   - slider title/text
   - site meta content

--------------------------------------------------
DATABASE DESIGN INSTRUCTIONS
--------------------------------------------------

Use the user’s schema as base inspiration, but improve it heavily.

### General Rules
- use foreignId()->constrained() wherever possible
- add indexes where needed
- use softDeletes() on key entities
- use slug columns for SEO-friendly routes
- avoid storing numbers in string columns
- replace old-style loose integers with proper foreign keys
- use timestamps consistently
- use booleans with meaningful defaults
- add nullable only where truly needed

### Keep and Improve These Existing Modules
- users
- site_settings
- smtp_settings
- menugroups
- menus
- pages
- modules
- image_presets
- blogcategories
- blogtags
- blogs
- que_types
- categories
- courses
- series
- topics
- questions
- sliders

### Add These Missing Core Tables
- languages
- category_translations
- course_translations
- series_translations
- topic_translations
- question_translations
- blog_translations
- page_translations
- module_translations
- slider_translations
- user_attempts
- user_answers
- enrollments
- question_import_logs
- activity_logs (optional if useful)

### Improve users table
- add locale
- remove enum role in favor of Spatie roles/permissions [web:30]
- keep status
- allow avatar/photo
- keep top score if still useful
- add soft deletes

### Improve questions table
Current schema is weak because answers are hardcoded as ans1, ans2, ans3, ans4 in same row.
Refactor into:
- questions main table for logic fields
- question_translations table for translated text/options

questions table should contain:
- id
- topic_id
- que_type_id
- image nullable
- marks
- negative_marks decimal
- correct_option nullable
- shuffle_options boolean
- difficulty nullable
- status
- timestamps
- softDeletes

question_translations table should contain:
- id
- question_id
- locale
- question_text
- option_1 nullable
- option_2 nullable
- option_3 nullable
- option_4 nullable
- option_5 nullable if needed
- solution nullable
- hint nullable
- unique(question_id, locale)

### Improve topics table
Replace:
- timer string
- started_at date only

With:
- duration_minutes unsigned integer
- starts_at timestamp nullable
- ends_at timestamp nullable
- passing_marks nullable
- total_questions nullable
- calculator boolean
- show_result boolean
- show_solution boolean
- shuffle_questions boolean

### Improve series table
- price decimal
- is_free boolean
- sale_price nullable
- start/end nullable
- short description + full description in translation table

### Add attempts tables
user_attempts:
- user_id
- topic_id
- started_at
- submitted_at
- time_taken_seconds
- total_questions
- attempted_questions
- correct_answers
- wrong_answers
- skipped_answers
- total_marks
- obtained_marks
- percentage
- result_status (pass/fail)
- status (in_progress/completed/expired)
- timestamps

user_answers:
- user_attempt_id
- question_id
- selected_option nullable
- is_correct
- is_skipped
- marks_awarded
- answered_at
- timestamps

### Add enrollments
- user_id
- series_id
- payment_status
- amount
- enrolled_at
- expires_at

--------------------------------------------------
PACKAGE USAGE REQUIREMENTS
--------------------------------------------------

### 1. Spatie Laravel Permission
Use Spatie Laravel Permission for:
- roles: super-admin, admin, instructor, moderator, student
- permissions: manage users, manage categories, manage courses, manage topics, manage questions, import questions, export questions, manage settings, manage blogs, attempt quiz, view results, etc. [web:30]

Do not use a custom enum-based role system as the main authorization layer.
Seed roles and permissions properly [web:30].

### 2. Maatwebsite Excel
Use Laravel Excel for:
- import questions in bulk
- export questions by topic/course/series
- downloadable import sample file [web:28][web:22]

The import should support multilingual columns such as:
- topic_id
- que_type
- marks
- negative_marks
- question_en
- option1_en
- option2_en
- option3_en
- option4_en
- solution_en
- question_hi
- option1_hi
- option2_hi
- option3_hi
- option4_hi
- solution_hi

Validate rows carefully and log failed rows [web:22][web:28].

### 3. Yajra DataTables
Use Yajra DataTables for admin listing pages:
- users
- categories
- courses
- series
- topics
- questions
- blogs
- attempts [web:21]

Use server-side processing and action buttons in Blade partials.

### 4. Intervention Image
Use Intervention Image for:
- question images
- slider images
- blog images
- page/module images
- profile images

Use image_presets table for resize/crop presets and organize uploads cleanly.

### 5. Laravel Sanctum
Add Sanctum-ready authentication endpoints for future app use:
- login
- logout
- profile
- quiz list
- quiz attempt submit

But keep the main project Blade-based, not SPA-based.

--------------------------------------------------
BLADE ARCHITECTURE REQUIREMENTS
--------------------------------------------------

Use Blade structure like this:

- resources/views/layouts/app.blade.php
- resources/views/layouts/admin.blade.php
- resources/views/components/
- resources/views/partials/
- resources/views/frontend/
- resources/views/admin/
- resources/views/user/

Include:
- master layout
- header
- footer
- sidebar
- breadcrumb component
- alert component
- validation error component
- language switcher partial
- RTL-aware layout support

Use Blade components for:
- buttons
- cards
- modal
- table wrapper
- status badge
- form input/select/textarea
- page header

Use @lang / __() for interface text in Blade [web:16][web:18].

--------------------------------------------------
ROUTES AND URL STRUCTURE
--------------------------------------------------

Create route groups for:

- public web routes
- authenticated user routes
- admin routes with role/permission middleware
- api routes protected by sanctum

Example route structure:
- /
- /about
- /courses
- /courses/{slug}
- /series/{slug}
- /topics/{slug}
- /quiz/{topic}/start
- /quiz/{attempt}/question/{index}
- /quiz/{attempt}/submit
- /leaderboard
- /dashboard
- /admin
- /admin/questions
- /admin/questions/import
- /admin/questions/export

Locale can be managed by middleware/session instead of forcing locale in URL, unless needed.

--------------------------------------------------
ADMIN PANEL REQUIREMENTS
--------------------------------------------------

Create a clean Blade admin panel with:
- sidebar navigation
- dashboard cards
- charts optional
- DataTables
- permission-based menu visibility
- CRUD pages
- bulk actions
- import/export UI
- image upload previews
- translation tabs per supported language

For translatable forms:
- use Bootstrap nav-tabs or custom tabs
- one tab per language
- save translations cleanly

--------------------------------------------------
QUIZ FLOW REQUIREMENTS
--------------------------------------------------

Build this exact flow:

1. User opens topic details page
2. User sees instructions, duration, marks, negative marking, total questions
3. User clicks Start Quiz
4. Create user_attempt
5. Load questions in selected locale, fallback to default language
6. Save each answer asynchronously or on next button
7. Allow mark for review
8. Auto submit when timer ends
9. On submit:
   - calculate score
   - apply negative marking
   - calculate correct/wrong/skipped
   - percentage
   - pass/fail
   - rank if needed
   - update user top score if higher
10. Show result page
11. Show answer review page if allowed

--------------------------------------------------
BUSINESS LOGIC REQUIREMENTS
--------------------------------------------------

Implement service classes for:
- QuizAttemptService
- ResultCalculationService
- TranslationResolverService
- QuestionImportService
- ImageUploadService

Use Form Requests for validation.
Use policies or permission middleware for admin authorization.
Use database transactions where needed.

--------------------------------------------------
SEEDERS
--------------------------------------------------

Create seeders for:
- default languages
- roles and permissions
- admin user
- question types
- demo category/course/series/topic
- sample translated questions

--------------------------------------------------
DELIVERABLE ORDER
--------------------------------------------------

Generate the project in this order:

1. Final improved database schema design
2. Laravel migrations
3. Model relationships
4. Seeders
5. Middleware for locale
6. Permission setup
7. Controllers
8. Form requests
9. Services
10. Web routes
11. API routes
12. Blade layouts
13. Admin CRUD blades
14. Frontend quiz blades
15. DataTables integration
16. Excel import/export classes
17. Sanctum endpoints
18. Final folder structure

--------------------------------------------------
CODE QUALITY RULES
--------------------------------------------------

- Follow Laravel 12 best practices [web:29]
- Use PHP 8.2 features where useful
- Use named routes
- Use route model binding
- Avoid duplicated logic
- Use eager loading
- Add indexes for performance
- Escape output in Blade
- Protect admin routes with permission middleware
- Use CSRF protection
- Use validation everywhere
- Keep controllers thin
- Use services for heavy business logic

--------------------------------------------------
OUTPUT FORMAT
--------------------------------------------------

Return:
1. architecture overview
2. improved schema explanation
3. all migrations
4. all models with relationships
5. middleware
6. routes
7. controllers
8. services
9. blade views
10. import/export implementation
11. permission seeder
12. step-by-step setup instructions

Start with the improved schema and migrations first.
