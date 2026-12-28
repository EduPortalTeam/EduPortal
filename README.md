# BangaloreEducation.com

**Your Complete Educational Discovery Platform in Bangalore.**

BangaloreEducation.com is a Laravel and Blade education discovery portal for learners, families and education providers in Bangalore. Its frontend brings education categories, provider search, locality browsing, comparison, favourites, editorial areas and role-oriented workspaces into a shared responsive interface.

Institution names, ratings, reviews, fees, admissions, statistics and editorial content are not fabricated. The directory contains clearly labelled fictional interface samples only. Account, admin and business screens are previews until their backend services are connected.

## Technology

- Laravel 13 and PHP 8.x
- Laravel Blade
- HTML5 and CSS3
- Bootstrap 5.3
- JavaScript ES6+ and Alpine.js
- Vite for asset builds
- MySQL is the intended production database; local database settings follow the project environment configuration

React, Vue and Tailwind CSS are not used by the frontend build.

## Frontend architecture

- `resources/views/layouts/app.blade.php` supplies the document shell, shared styles, Vite assets and navigation/footer includes.
- `resources/views/components/` contains shared navigation, footer, contact form, category cards, breadcrumbs, search, dashboard statistics, empty states, informational modal and role workspace sidebar.
- `resources/views/home.blade.php` is the public landing page.
- `resources/views/pages/catalog.blade.php` supplies shared page shells for directory, search, auth, informational and workspace views.
- `resources/views/pages/category.blade.php`, `institution.blade.php` and `article.blade.php` supply dedicated detail shells.
- `config/education.php` is the single source for the 19 education sectors and their subcategories.
- `resources/css/app.css` imports the shared design styles from `home.css` and `components.css`.
- `resources/js/app.js` registers Alpine search, advanced filter, compare, favourites, tabs, dashboard navigation and contact form behaviours.
- `routes/web.php` preserves the contact submission route and registers public frontend view routes.

## Public pages

- Homepage with education search, category shortcuts, illustrative featured listing cards, localities, courses and services, admissions/events, updates, article area, sponsored placement types, top-rated/newly registered empty states, benefits, process and institution registration CTA.
- Education category directory and category detail pages, including subcategories.
- Institution directory, search results and institution profile interface.
- Advanced search controls for category, subcategory, course, locality, PIN code, education board, fee band, distance, rating, facilities and sorting.
- Compare and favourites interfaces. Fictional sample selections remain in browser storage only.
- Ratings and reviews interface with empty state and a non-submitting review form preview.
- Enquiries and conversational search previews.
- Courses and specializations, education updates, admission/events, offers and promotions, localities, articles and career guidance.
- About, contact, FAQ, advertising, terms and privacy pages.

The existing contact form remains connected to `POST /contact`. No other enquiry endpoint is assumed.

## Authentication interfaces

Login entry points are provided for students/parents, institution owners and admins. Registration paths are provided for students/parents and institution owners. Forgot/reset password and email verification screens are present. Admin registration is not offered.

Only the contact submission is currently connected to backend functionality. Authentication forms do not sign in, register accounts or send reset/verification messages.

### Temporary demo access

The login page also includes isolated frontend-only demo access for previewing role workspaces. Select a role or use its prefilled credentials:

| Role | Demo email | Demo password | Workspace |
| --- | --- | --- | --- |
| Student / parent | `student.demo@bangaloreeducation.com` | `Student@123` | `/dashboard/student` |
| Institution owner | `owner.demo@bangaloreeducation.com` | `Owner@123` | `/dashboard/institution` |
| Admin | `admin.demo@bangaloreeducation.com` | `Admin@123` | `/dashboard/admin` |

This is a public UI preview, not authentication. The demo credentials are visible in frontend source by design, and are not valid production accounts. A role marker is kept in `sessionStorage` only; passwords are not stored. The workspace shows a Demo Mode label and provides a demo logout button. No backend data or account permissions are changed.

## Dashboard modules

### Student / parent

Overview, profile, saved/favourite institutions, compare, recently viewed, enquiries and responses, reviews, notifications and settings navigation.

### Institution owner

Overview, profile/listings, courses, facilities/gallery, contact/admissions, enquiries, reviews, subscriptions, advertising, promotions, analytics and settings navigation.

### Admin role previews

- Super admin: users, institutions, categories/subcategories, permissions, verification, ads, subscriptions, payments, enquiries, complaints, content, reporting and system settings.
- Support admin: customer queries, complaints, enquiries and issue resolution.
- Content manager: articles, news, announcements, events, banners and publishing queue.
- Verification team: pending registrations, documents, approvals/rejections and verification history.
- Finance admin: subscriptions, payment records, invoices, refunds and revenue reporting.
- Marketing admin: advertisements, sponsored listings, campaigns, offers and marketing content.
- Analytics admin: portal, registration, user activity, enquiry, revenue and performance reporting.

Each role preview shows a role-specific menu. These screens contain no account data and do not enforce authorization. Backend authentication and permissions must provide that boundary.

## Shared components and interactions

Reusable Blade components include the header/navigation, footer, category cards, breadcrumbs, search, dashboard statistics, empty states, informational modal, dashboard sidebar and contact form. Bootstrap provides responsive grid, dropdown, navigation and modal behaviour. Alpine.js handles filtering/sorting sample cards, compare/favourite selection, FAQ/profile tabs, workspace menu selection, notices and contact form feedback.

Responsive layouts include mobile, tablet and desktop breakpoints. Reduced-motion preferences and keyboard focus styles are included.

The persistent EduAssist widget offers suggested education discovery prompts, accepts typed messages, and displays a simulated comparison preview with illustrative criteria and links to sample profile/compare screens. Its responses are local frontend demonstrations and do not call an AI service.

## Backend integration still required

- Verified institution and course data, locality/PIN search, real filters/sorting, map data and profile galleries.
- User authentication, role assignment, registration, verification, password recovery and logout.
- Persistent favourites, comparison history, recently viewed items and user enquiries/responses.
- Institution profile/document uploads, verification decisions and owner management actions.
- Review submission/moderation and genuine ratings/testimonials.
- AI search service, admissions/events/news/articles/promotions content.
- Role-authorized admin APIs, data tables, charts, pagination and CRUD operations.
- Subscription plans, payments, invoices, refunds, advertisements and campaign analytics.
- Approved terms/privacy copy and support workflow.

No controller, migration or database schema changes were made for the frontend previews.

## Local development

Install dependencies and configure the existing project environment:

```sh
composer install
npm install
```

If needed, copy `.env.example` to `.env`, set the database values for your local setup, then run `php artisan key:generate`. Run migrations only when required by the backend team and the configured local database.

Use two terminals:

```sh
php artisan serve
```

```sh
npm run dev
```

Build production assets with:

```sh
npm run build
```

Run the Laravel test suite with:

```sh
php artisan test --compact
```

## Verification

The frontend feature tests cover route rendering, the 19-category directory, invalid category handling, public auth entry paths and role-specific admin preview navigation. The contact endpoint remains covered by the existing tests.
