# 🎓 EduPortal — Discover. Compare. Choose the Right School.

**EduPortal** is a web-based school discovery platform designed to help parents find, explore, and compare schools based on their preferences.

Finding the right school is an important decision. EduPortal aims to simplify this process by bringing school information, search filters, comparisons, and essential details together in one convenient platform.

Our goal is to make school discovery more transparent, accessible, and convenient for parents while providing schools with an opportunity to improve their online visibility.

---

## 📌 Table of Contents

- [About the Project](#-about-the-project)
- [Project Objectives](#-project-objectives)
- [Key Features](#-key-features)
- [Search and Filter Workflow](#-search-and-filter-workflow)
- [Technology Stack](#-technology-stack)
- [Project Architecture](#-project-architecture)
- [Project Structure](#-project-structure)
- [Getting Started](#-getting-started)
- [Environment Configuration](#-environment-configuration)
- [Running the Application](#-running-the-application)
- [Database Setup](#-database-setup)
- [Development Workflow](#-development-workflow)
- [Testing and Verification](#-testing-and-verification)
- [Future Enhancements](#-future-enhancements)
- [Contributing](#-contributing)
- [Team](#-team)
- [License](#-license)
- [Security Guidelines](#-security-guidelines)
- [Support the Project](#-support-the-project)

---

## 📖 About the Project

Choosing a school can be challenging for parents because school information is often scattered across different websites and platforms.

EduPortal aims to solve this problem by providing a centralized platform where parents can:

- Discover schools based on location and preferences.
- Explore school profiles and available information.
- Compare multiple schools.
- Understand different school boards and categories.
- Access relevant school details in one place.

The platform also aims to help educational institutions showcase their facilities, academic offerings, and other important information.

EduPortal is designed with a user-centric approach, ensuring that parents can access important school information through a simple and organized interface.


**EduPortal brings parents and schools closer through a simple and organized digital experience.**

---

## 🎯 Project Objectives

1. Develop a centralized school discovery platform.
2. Make school searching easier through multiple filters.
3. Allow parents to compare schools based on relevant information.
4. Provide a clean, responsive, and user-friendly interface.
5. Help schools improve their digital presence.
6. Build a scalable web application that can support additional features in the future.

---

## ✨ Key Features

### 1. Homepage
- Modern and responsive landing page.
- Clear navigation and user-friendly layout.
- Introduction to the EduPortal platform.
- Featured schools and important sections.

### 2. School Discovery
- Search schools by name.
- Filter schools based on location.
- Explore schools based on education boards.
- Browse different school categories.
- Apply multiple filters together to narrow down school results.
- Clear all applied filters to start a new search.

### 3. School Comparison
- Compare multiple schools.
- View important school information together.
- Make school selection easier.

### 4. School Categories
Explore different categories of educational institutions through organized sections.

### 5. How It Works
A simple explanation of how parents can discover, explore, and compare schools.

### 6. School Promotion
A dedicated section for schools interested in listing their institutions on EduPortal.

### 7. Contact Section
Provides a way for users to reach the EduPortal team.

> Note: Features are being developed incrementally. Availability of individual features depends on the current development stage.

## 🔎 Search and Filter Workflow

EduPortal provides a school search interface that helps users find schools based on their preferences.

Users can refine their search using the following filters:

- **School Name:** Search for a school using its name.
- **Location:** Filter schools based on their location.
- **Education Board:** Select the preferred education board.
- **School Type:** Filter schools based on their category or type.
- **Combined Filters:** Apply multiple filters together to narrow down the results.
- **Clear Filters:** Reset all selected filters and start a fresh search.

The frontend uses Alpine.js to manage filter values and synchronize the search criteria across the school discovery interface.

---

## 🛠️ Technology Stack

EduPortal uses a modern web development stack.

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Styling and responsive layouts |
| Bootstrap 5.3 | UI components and responsive design |
| JavaScript | Client-side functionality |
| Alpine.js | Lightweight frontend interactions |
| PHP 8.4+ | Backend programming |
| Laravel 13 | Backend framework |
| MySQL | Planned production database |
| SQLite | Local development database |
| Vite | Frontend asset compilation |
| Git & GitHub | Version control and collaboration |
| Visual Studio Code | Development environment |

### Why These Technologies?

- **Laravel:** Provides a structured backend architecture, routing, middleware, authentication support, and database integration.
- **Bootstrap:** Helps build responsive and consistent user interfaces.
- **Alpine.js:** Enables lightweight interactive frontend components.
- **SQLite:** Allows developers to run the application locally without installing a database server.
- **MySQL:** Provides a suitable relational database option for future deployment.

---

## 🏗️ Project Architecture

EduPortal follows Laravel's MVC (Model-View-Controller) architecture.

```text
             USER
               |
               v
          WEB BROWSER
               |
               v
        FRONTEND INTERFACE
       HTML | CSS | Bootstrap
       JavaScript | Alpine.js
               |
               v
          LARAVEL ROUTES
               |
               v
            CONTROLLER
               |
               v
             MODEL
               |
               v
            DATABASE
         SQLite / MySQL
```

### MVC Architecture

| Component | Responsibility |
|---|---|
| Model | Handles application data and database interactions. |
| View | Displays the user interface using Blade templates. |
| Controller | Handles requests and application logic. |
| Routes | Define application URLs and connect them to controllers. |

---

## 📁 Project Structure

The important directories and files are organized as follows:

```text
Education_Portal/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
│   └── cache/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
│
├── public/
│   ├── images/
│   ├── favicon.ico
│   └── index.php
│
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   └── home.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   └── home.js
│   │
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── home.blade.php
│       └── welcome.blade.php
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
│
├── tests/
│
├── vendor/
│
├── node_modules/
│
├── .env
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

**Note:** Some directories and files may be added as development progresses. `vendor/`, `node_modules/`, and `.env` are generated or local environment files and should not be committed to GitHub.

---

# 🚀 Getting Started

Follow these instructions to set up EduPortal on your local machine.

## 1. Prerequisites

Install the following software before starting:

| Software | Requirement |
|---|---|
| PHP | 8.4.1 or newer for the current dependency lockfile |
| Composer | Latest stable version |
| Node.js | 20.19+ or 22.12+ |
| npm | Compatible with installed Node.js |
| Git | Latest stable version |
| Visual Studio Code | Recommended editor |

You can verify your installations using:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

---

## 2. Clone the Repository

Open PowerShell or the VS Code terminal.

```bash
git clone https://github.com/NaveenRoyallll/Education_Portal.git
```

Navigate into the project:

```bash
cd Education_Portal
```

Open the project in VS Code:

```bash
code .
```

---

## 3. Install Backend Dependencies

Run:

```bash
composer install
```

This installs the PHP dependencies defined in `composer.lock`.

**Important:** Use `composer install` rather than `composer update` when setting up the project. This ensures that everyone installs the dependency versions defined by the project.

---

## 4. Install Frontend Dependencies

Run:

```bash
npm install
```

This installs the JavaScript dependencies defined in `package-lock.json`.

---

## 5. Configure Environment Variables

Create your local `.env` file from the example file:

### Windows PowerShell

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

Open `.env` and configure your local environment.

---

## 6. Configure SQLite Database

For local development, EduPortal can use SQLite.

### Step 1: Configure `.env`

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Step 2: Create the SQLite database file

Run:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

### Step 3: Configure local sessions, cache and queues

For a simple local setup, use:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### Step 4: Clear configuration cache

```bash
php artisan config:clear
```

### Step 5: Run migrations

```bash
php artisan migrate
```

Laravel will create the database tables defined by the project's migration files.

---

# ▶️ Running the Application

EduPortal uses Laravel and Vite during local development.

You need to run two development servers simultaneously.

### Terminal 1 — Laravel Backend

Open the first terminal in VS Code.

Run:

```bash
php artisan serve
```

The Laravel development server will be available at:

```text
http://127.0.0.1:8000
```

Keep this terminal running.

### Terminal 2 — Vite Frontend

Open a second terminal in VS Code.

Run:

```bash
npm run dev
```

Vite will start the frontend development server and watch for changes to CSS and JavaScript files.

Keep this terminal running as well.

### Access EduPortal

Open your browser and visit:

**http://127.0.0.1:8000**

You should now be able to access the locally running EduPortal application.

---

## 🧰 Useful Development Commands

| Command | Description |
|---|---|
| `composer install` | Install PHP dependencies |
| `npm install` | Install frontend dependencies |
| `php artisan serve` | Start Laravel server |
| `npm run dev` | Start Vite development server |
| `npm run build` | Build production frontend assets |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:status` | Check migration status |
| `php artisan config:clear` | Clear configuration cache |
| `php artisan cache:clear` | Clear application cache |
| `php artisan route:list` | Display registered routes |
| `php artisan make:controller ControllerName` | Create a controller |
| `php artisan make:model ModelName -m` | Create a model and migration |
| `php artisan make:migration create_table_name` | Create a migration |
| `php artisan optimize:clear` | Clear Laravel optimization caches |

---

## 🔄 Development Workflow

To maintain consistency and avoid conflicts, follow a common Git workflow.

### 1. Pull the Latest Changes

Before starting development:

```bash
git pull origin main
```

If your team is working on another integration branch, pull from that branch instead.

### 2. Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
```

Example:

```bash
git checkout -b feature/school-search
```

### 3. Make Your Changes

Develop your assigned feature using the existing project structure.

### 4. Check Your Changes

```bash
git status
```

Review the modified files before committing.

### 5. Commit Your Changes

```bash
git add .
git commit -m "Add school search functionality"
```

### 6. Push Your Branch

```bash
git push origin feature/school-search
```

### 7. Create a Pull Request

Open GitHub and create a Pull Request to merge your feature branch into the team's integration branch.

Wait for review and approval before merging.

---

## 🧪 Testing and Verification

After making changes, verify that the application works as expected.

### School Search and Filters

- [ ] Search for schools using their names.
- [ ] Filter schools by location.
- [ ] Filter schools by education board.
- [ ] Filter schools by school type.
- [ ] Apply multiple filters together.
- [ ] Use the Clear Filters button to reset the search.
- [ ] Verify that the search interface works correctly after resetting filters.

### Frontend Build

Run the following command to check the frontend build:

```bash
npm run build
```

## 👥 Team Collaboration Guidelines

To keep development organized:

1. Every team member should work on an assigned feature.
2. Avoid modifying the same files unnecessarily.
3. Pull the latest changes before beginning new work.
4. Use meaningful branch names and commit messages.
5. Do not commit `.env`, `vendor/`, or `node_modules/`.
6. Test your changes before creating a Pull Request.
7. Communicate changes that affect shared components or project architecture.

### Suggested Branch Naming

```text
main
│
├── feature/homepage
├── feature/school-search
├── feature/school-comparison
├── feature/authentication
├── feature/school-profiles
└── feature/contact
```

---

# 🔮 Future Enhancements

The following features are potential future additions to EduPortal:

- [ ] User registration and authentication.
- [ ] Parent and school administrator dashboards.
- [ ] Advanced school search and filtering.
- [ ] Detailed school profile pages.
- [ ] School comparison functionality.
- [ ] School listing and management portal.
- [ ] School ratings and reviews.
- [ ] Image galleries and infrastructure details.
- [ ] Location-based school discovery.
- [ ] Admin dashboard and content management.
- [ ] Email notifications.
- [ ] Production deployment and performance optimization.

---

## 🔐 Security Guidelines

- Never commit your `.env` file.
- Never expose application keys, database credentials, or API secrets.
- Keep `.env.example` free of private credentials.
- Validate and sanitize user-submitted data.
- Use Laravel's built-in authentication and security features.
- Keep PHP and JavaScript dependencies updated through reviewed dependency changes.

---

## 🤝 Contributing

Contributions from team members are welcome.

To contribute:

1. Fork or clone the repository, depending on your team permissions.
2. Create a feature branch.
3. Implement your changes.
4. Test your implementation.
5. Commit your changes with a meaningful message.
6. Push your branch.
7. Open a Pull Request for review.

Please follow the project's coding standards and existing directory structure.

---

## 👨‍💻 Team

**EduPortal Development Team**

A collaborative development project focused on building a convenient and accessible school discovery platform.

**Repository:**
https://github.com/NaveenRoyallll/Education_Portal

---

## 📄 License

This project is currently developed as a collaborative project.

A formal open-source license can be added when the project ownership and distribution terms are finalized.

---

## ⭐ Support the Project

If you find EduPortal interesting, consider giving the repository a ⭐ on GitHub.

Your support motivates us to keep improving the platform.

**EduPortal — Making School Discovery Simpler.**
