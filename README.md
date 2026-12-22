# Jade Ruby L. Tito — Portfolio with Admin Dashboard

**IT 110 Web Systems and Technologies — Final Project (Caraga State University)**

A public portfolio that shows my profile, skills, and projects, plus a private dashboard where I, the portfolio owner, can add, edit, and delete projects and read messages from visitors.

Built with the **Laravel Vue Starter Kit** (Laravel 13, Inertia, Vue 3, Tailwind), **FormKit** for the project form, and **Laravel Form Requests** for server-side validation.

## Features

| Module                                | What it does                                                                                                                                                                                |
| ------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Public Portfolio (`/`)                | Profile, about, skills, latest saved projects, experience, and a contact form. Converted from my original HTML/CSS portfolio into Vue components (`resources/js/components/portfolio`).     |
| Manage Projects (`/projects`)         | Owner-only page in the starter kit sidebar. Add, edit, and delete projects with a FormKit form. Changes appear on the public portfolio after a refresh.                                     |
| Owner Access                          | Uses the starter kit's sign-in. Only a user with `is_owner = true` can open Manage Projects or send project requests (`EnsureUserIsOwner` middleware + `authorize()` in the Form Requests). |
| **Bonus:** Contact & Inbox (`/inbox`) | Visitors send their name, email, subject, and message. Each one is saved, and the owner can read them in a private inbox and mark them as read.                                             |

## Database

**SQLite** (the file `database/database.sqlite`). No server to install.

| Table      | Fields                                                                                |
| ---------- | ------------------------------------------------------------------------------------- |
| `users`    | Starter kit table + `is_owner` (boolean)                                              |
| `projects` | `title` (required), `description`, `category`, `project_url`, `image_url`, timestamps |
| `messages` | `name`, `email`, `subject`, `message`, `read_at`, timestamps                          |

Migrations are in `database/migrations`, and starter data is in `database/seeders/DatabaseSeeder.php`.

## Setup and run (Windows)

Requirements: PHP 8.3+, Composer, Node.js 20+.

**Quick way:** from this folder, run the one-time setup script. It installs PHP/Composer/Node if they're missing, then does every step below.

```powershell
powershell -ExecutionPolicy Bypass -File .\setup.ps1
```

**Manual way:**

```bash
composer install
copy .env.example .env          # (cp on macOS/Linux)
php artisan key:generate
type nul > database\database.sqlite   # (touch on macOS/Linux)
php artisan migrate --seed
npm install
npm run build
```

**Run it:**

```bash
composer run dev
```

Then open http://localhost:8000. (Alternative: run `php artisan serve` in one terminal and `npm run dev` in another.)

## Demo owner account

The seeder creates the portfolio owner from these `.env` values (change them before seeding):

```
OWNER_NAME="Jade Ruby L. Tito"
OWNER_EMAIL=owner@portfolio.test
OWNER_PASSWORD=password
```

```bash
php artisan db:seed            # creates/updates the owner account
```

It also creates a **non-owner** account for testing access: `visitor@portfolio.test` / `password`.

To make any other existing user the owner:

```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->update(['is_owner' => true]);
```

## How it's organized

| Layer        | Files                                                                                                                                                                   |
| ------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Routes       | `routes/web.php` — public `/` and `POST /contact`; `auth` + `verified` + `EnsureUserIsOwner` group for `projects` (resource: index, store, update, destroy) and `inbox` |
| Controllers  | `PortfolioController`, `ProjectController`, `MessageController`                                                                                                         |
| Validation   | `app/Http/Requests/Projects/StoreProjectRequest.php`, `UpdateProjectRequest.php`, `Contact/StoreMessageRequest.php`                                                     |
| Access       | `app/Http/Middleware/EnsureUserIsOwner.php`                                                                                                                             |
| Vue pages    | `pages/Portfolio.vue`, `pages/projects/Index.vue`, `pages/inbox/Index.vue`, `pages/Dashboard.vue`                                                                       |
| FormKit form | `components/ProjectForm.vue` (Laravel errors are shown under each field with `node.setErrors`)                                                                          |
| Sidebar      | `components/AppSidebar.vue` (Manage Projects and Inbox only appear for the owner)                                                                                       |

## Screenshots

**Public portfolio**

![Public portfolio](docs/screenshots/portfolio.jpg)
![Projects section](docs/screenshots/portfolio-projects.jpg)

**Dashboard (owner)**

![Dashboard](docs/screenshots/dashboard.jpg)

**Manage Projects**

![Manage Projects](docs/screenshots/manage-projects.jpg)

**Inbox (bonus)**

![Inbox](docs/screenshots/inbox.jpg)

**Phone width (375px)**: portfolio, projects, and Manage Projects

![Phone layout](docs/screenshots/phone.jpg)

## Browser checks

| Check                           | Result                                                                                                                                                                                              |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Add, edit, and delete a project | ✅ Added "IT 110 Portfolio Dashboard", renamed it to "IT 110 Portfolio (Edited)", then deleted it. Each change showed on the public portfolio after a refresh. |
| Submit an invalid project       | ✅ An empty title shows "Please enter a project title." and no record is saved (checked in FormKit and again by the Form Request on the server).                                                    |
| Owner access                    | ✅ A signed-out visitor going to `/projects` is sent to the sign-in page. Signed in as `visitor@portfolio.test`, `/projects` returns **403 Forbidden** and the sidebar has no Manage Projects link. |
| Layout | ✅ Checked at 1536px desktop and 375px phone width. No sideways scrolling, the portfolio nav wraps, the project cards stack, and the dashboard sidebar collapses into a menu. |
| Bonus: contact & inbox | ✅ An empty contact form shows "required" messages. A sent message appears in the inbox as "New", and "Mark as read" lowers the unread count. |

Automated tests for the same checks: `php artisan test --filter=ProjectManagementTest`.

## Video demonstration

Link: [Watch the video demonstration](https://drive.google.com/file/d/1QbSYxCWjf1oI-YQRdlWizeTo0EQlq4lY/view?usp=drive_link)
