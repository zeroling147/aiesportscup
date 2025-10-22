# NEW MODULE: COURSES

A comprehensive developer guide for building and integrating the Courses module across the public site, customer dashboard, and super admin CMS.

## Overview
- Objective: Add a “Courses” module with public listing, customer interest registration, customer dashboard visibility, and super admin management (CRUD and interest viewing).
- Scope: Frontend (public), Customer Dashboard, Super Admin (CMS). No payments or real enrollment workflows in this phase.

## Prerequisites
- Laravel app running with `mysql` configured.
- Authentication enabled; customers must be logged in to register interest.
- Admin role/permissions in place to protect `admin` routes.
- Base layouts:
  - Public: `resources/views/front_end/layout/app.blade.php` (includes `@yield('scripts')` for page-specific JS).
  - Dashboard and Admin: use their existing base layouts under `resources/views`.

## Data Model
- Course
  - title, slug, summary, description, cover image, status (`draft`/`published`), optional `starts_at`/`ends_at`.
- CourseInterest
  - Tracks a logged-in user’s interest in a course. Unique per (`course_id`, `user_id`).

## Database Schema
Create two tables: `courses` and `course_interests`.

- `courses`
  - `id` (PK), `title` (string, unique), `slug` (string, unique), `summary` (text, nullable)
  - `description` (longText, nullable), `cover_image` (string, nullable)
  - `status` (enum: `draft`, `published`)
  - `starts_at` (datetime, nullable), `ends_at` (datetime, nullable)
  - `created_at`, `updated_at`
- `course_interests`
  - `id` (PK), `course_id` (FK  `courses.id`), `user_id` (FK  `users.id`)
  - `note` (text, nullable)
  - Unique constraint: (`course_id`, `user_id`)
  - `created_at`, `updated_at`

## Models
- `app/Models/Course.php`
  - Fillable: `title`, `slug`, `summary`, `description`, `cover_image`, `status`, `starts_at`, `ends_at`
  - Relationships: `interests()`  hasMany `CourseInterest`
  - Scopes: `published()`  `status = 'published'`
- `app/Models/CourseInterest.php`
  - Fillable: `course_id`, `user_id`, `note`
  - Relationships: `course()`  belongsTo `Course`; `user()`  belongsTo `User`

## Routes
- Public (`routes/web.php`)
  - `GET /courses`  list published courses
  - `GET /courses/{slug}`  course detail
  - `POST /courses/{id}/interest` (auth required)  register interest
- Customer Dashboard (in `routes/web.php` under `auth` group or `routes/auth.php`)
  - `GET /dashboard/courses/interests`  list my interests
  - `DELETE /dashboard/courses/interests/{id}`  remove interest
- Super Admin (`routes/admin.php`)
  - `GET /admin/courses`  list
  - `GET /admin/courses/create`  create form
  - `POST /admin/courses`  store
  - `GET /admin/courses/{id}/edit`  edit form
  - `PUT /admin/courses/{id}`  update
  - `DELETE /admin/courses/{id}`  delete
  - `GET /admin/courses/{id}/interests`  view interests for a course

## Controllers
- Frontend: `app/Http/Controllers/FrontEnd/CourseController.php`
  - `index()`  paginated published courses
  - `show($slug)`  detail page; 404 if not found or `draft`
  - `registerInterest($id)`  auth-only; validate, enforce uniqueness, create interest
- Customer Dashboard: `app/Http/Controllers/User/CourseEnrollmentController.php`
  - `index()`  authenticated users interests (with course relation), paginated
  - `destroy($id)`  allow user to remove own interest
- Super Admin: `app/Http/Controllers/Admin/CourseAdminController.php`
  - `index()`  list courses (optional filters)
  - `create()` / `store()`  create with validation
  - `edit($id)` / `update($id)`  update
  - `destroy($id)`  delete (define policy if interests exist)
  - `interests($id)`  list users interested in the course

## Views
- Frontend: `resources/views/front_end/courses/`
  - `index.blade.php`: grid/list of courses with cover, title, summary; link to detail
  - `show.blade.php`: detail page with hero image, description, date range; interest button (auth-only)
- Customer Dashboard: `resources/views/user_dashboard/courses/`
  - `index.blade.php`: table of my interests (course title, registered date, remove action)
- Super Admin: `resources/views/admin/courses/`
  - `index.blade.php`: table of courses with status, dates, actions
  - `create.blade.php` / `edit.blade.php`: forms matching validation rules
  - `interests.blade.php`: list interested users with timestamps and optional notes

## Navigation Integration
- Public header (top menu on home page):
  - Add Courses linking to `/courses`
  - Update the header/navigation partial referenced by `resources/views/front_end/layout/app.blade.php`
- Customer Dashboard sidebar:
  - Add Course Interests linking to `/dashboard/courses/interests`
  - Update `resources/views/layouts/.../side-bar.blade.php`
- Super Admin menu:
  - Add Courses under Content/CMS linking to `/admin/courses`
  - Update the admin menu partial under `resources/views/admin/...`

## UI/UX Guidelines
- Match existing design system:
  - Typography: reuse current heading/body classes across front_end pages
  - Buttons: use existing `btn` classes and variants
  - Cards/lists: leverage component styles in `public/assets_front/css`
  - Forms: follow current input, label, error message styles
  - Images: maintain aspect ratio consistent with Portfolio/Blog modules
- Layout usage:
  - Frontend pages extend `resources/views/front_end/layout/app.blade.php`
  - Dashboard pages extend the current dashboard layout
  - Admin pages extend the admin base layout
- Scripts:
  - Use `@yield('scripts')` for page-specific JS when needed
  - Keep asset pipeline consistent (Vite or current approach)

## Validation Rules
- Course
  - `title`: required, 3100 chars, unique
  - `slug`: required, unique, slugified
  - `summary`: optional,  500 chars
  - `status`: in `draft`, `published`
  - `starts_at`/`ends_at`: nullable, valid dates; `ends_at`  `starts_at` when set
- Interest
  - `course_id`: must exist; course must be `published`
  - `user_id`: authenticated user
  - Unique per (`course_id`, `user_id`) via constraint and validation
  - `note`: optional,  1000 chars

## Security
- CSRF protection on all forms
- `auth` middleware for interest actions and dashboard routes
- Admin middleware/permissions for all `admin` course routes
- Authorization policy for destructive actions if needed
- Server-side validation; never trust client input

## File Impact Map
- Models
  - `app/Models/Course.php` (new)
  - `app/Models/CourseInterest.php` (new)
- Migrations
  - `database/migrations/*_create_courses_table.php` (new)
  - `database/migrations/*_create_course_interests_table.php` (new)
- Routes
  - `routes/web.php` (update: public + dashboard)
  - `routes/admin.php` (update: admin)
- Controllers
  - `app/Http/Controllers/FrontEnd/CourseController.php` (new)
  - `app/Http/Controllers/User/CourseEnrollmentController.php` (new)
  - `app/Http/Controllers/Admin/CourseAdminController.php` (new)
- Views
  - `resources/views/front_end/courses/index.blade.php` (new)
  - `resources/views/front_end/courses/show.blade.php` (new)
  - `resources/views/user_dashboard/courses/index.blade.php` (new)
  - `resources/views/admin/courses/index.blade.php` (new)
  - `resources/views/admin/courses/create.blade.php` (new)
  - `resources/views/admin/courses/edit.blade.php` (new)
  - `resources/views/admin/courses/interests.blade.php` (new)
- Navigation
  - Public header partial used by `resources/views/front_end/layout/app.blade.php` (update)
  - Dashboard sidebar partial under `resources/views/layouts/.../side-bar.blade.php` (update)
  - Admin menu partial under `resources/views/admin/...` (update)

## Acceptance Criteria
- Public
  - Courses appears in top menu and links to `/courses`
  - List shows only `published` courses; clicking opens detail page
  - Auth users can register interest; duplicates prevented; feedback messages shown
- Customer Dashboard
  - Course Interests page exists and lists my interests
  - I can remove an interest; list updates
- Super Admin
  - CRUD for courses; status toggling works
  - Interests per course view shows user details and timestamps
- Non-functional
  - UI consistent with current design system
  - Validations enforce rules; error messages are clear
  - No unauthorized access to admin/dashboard pages

## Implementation Steps
1. Create migrations for `courses` and `course_interests`.
2. Run migrations to create tables.
3. Implement `Course` and `CourseInterest` models with relationships.
4. Add public routes and implement `FrontEnd/CourseController`.
5. Build frontend views (`index`, `show`) and interest flow.
6. Add dashboard routes and implement `User/CourseEnrollmentController` + view.
7. Add admin routes and implement `Admin/CourseAdminController` + views.
8. Update public header, dashboard sidebar, and admin menu with Courses.
9. Validate UI/UX across devices; adjust styles to match existing modules.

## Testing
- Seed a few `published` courses; verify listing and detail pages.
- Register interest as a normal user; confirm appearance in dashboard list.
- Admin can create/edit/delete courses; confirm validation and visibility.
- Attempt duplicate interest; confirm prevention and messaging.
- Confirm unauthenticated users cannot post interest.

## Windows Commands (PowerShell)
- Create models and migrations
  - `php artisan make:model Course -m`
- Create interest model and migration
  - `php artisan make:model CourseInterest -m`
- Run migrations
  - `php artisan migrate`
