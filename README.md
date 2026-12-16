# Invoices Management System (نظام إدارة الفواتير)

A full-featured, Arabic RTL **Invoices & Billing Management System** built with **PHP 8.2** and **Laravel 12**. Designed to manage the complete invoice lifecycle—from creation, automated VAT calculation, and attachment storage to payment audit trails, archiving, dynamic reporting, Excel exports, and granular role-based access control.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-Templates-FF2D20?style=flat-square)
![JavaScript](https://img.shields.io/badge/JavaScript-jQuery%20%2F%20AJAX-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%204%20RTL-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## Table of Contents

- [Key Features](#key-features)
- [Technical Architecture & Highlights](#technical-architecture--highlights)
- [Technology Stack](#technology-stack)
- [Database Schema](#database-schema)
- [Routes & Modules Overview](#routes--modules-overview)
- [Local Setup & Installation](#local-setup--installation)
- [Project Structure](#project-structure)
- [License](#license)

---

## Key Features

### 1. Executive Analytics Dashboard
- Real-time KPI summary cards displaying totals, counts, and percentage breakdowns for:
  - **All Invoices**
  - **Paid Invoices**
  - **Unpaid Invoices**
  - **Partially Paid Invoices**
- Interactive **Bar Chart** and **Pie Chart** visualizing invoice status distribution (`HomeController` + Chart.js).

### 2. End-to-End Invoice Lifecycle Management
- **Dynamic Invoice Creation**: Selecting a Section automatically fetches its associated Products asynchronously via AJAX (`GET /section/{section}`).
- **Real-Time Financial Calculations**: Client-side JavaScript calculates net commission after discount, VAT amount (`5%` / `10%` or selected rate), and final total including VAT.
- **Status Segmentation**: Dedicated filtered views for All, Paid, Unpaid, Partially Paid, and Archived invoices.
- **Payment Status Tracking & Audit Trail**: Updating an invoice's payment status (`مدفوعة` / `مدفوعة جزئيا`) updates the main `invoices` record and appends an immutable history row in `invoices_details` recording the acting user, payment date, status, and notes.
- **Soft-Delete Archiving & Restoration**: Invoices can be archived (soft-deleted), listed in the archive view (`onlyTrashed()`), restored back to active records, or permanently force-deleted along with all associated attachment files on disk.

### 3. Document & Attachment Management
- Upload supporting documents (`pdf`, `jpeg`, `jpg`, `png`) directly during invoice creation or from the invoice details page.
- Stored securely via Laravel's `Storage` facade on the `public` disk (`storage/app/public/invoices`).
- Supports **in-browser preview**, **direct file download**, and **attachment deletion** with automatic cleanup from storage.

### 4. Print Preview & Excel Export
- **Print-Ready View**: Dedicated invoice print template (`print/{invoice}`) using `@media print` CSS rules and DOM print isolation so navigation chrome is hidden when printing.
- **Excel Export**: One-click `.xlsx` export of all invoices via `InvoicesExport` (`invoices/export`).

### 5. Dynamic Search & Reporting
- **Invoices Report**: Filter invoices by status (`الكل`, `مدفوعة`, `غير مدفوعة`, `مدفوعة جزئيا`) with optional `start_at` / `end_at` date range filtering, or search directly by exact invoice number.
- **Customers Report**: Filter invoices by **Section**, dynamically loaded **Product** (AJAX), and optional invoice date range.

### 6. Sections & Products Catalog
- Full CRUD management for **Sections** (with unique name validation and creator tracking) and **Products** linked via foreign key to their parent section.

### 7. Role-Based Access Control (RBAC) & Account Status Enforcement
- Fine-grained permission system with **38 Arabic permissions** covering invoices, reports, exports, attachments, users, roles, sections, products, and notifications.
- Permissions are enforced both in the **UI** (`@can(...)` Blade directives) and at the **Controller/Middleware layer** (e.g., `RoleController` route middleware).
- Custom **`ActiveUser` middleware** (`active` alias registered in `bootstrap/app.php`) verifies that authenticated users have an active status (`مفعل`), returning HTTP `403` otherwise.

### 8. Dual-Channel Notifications & Live Polling
- Creating a new invoice dispatches:
  - **Email Notification** (`AddInvoice`) containing a direct link to the invoice print page.
  - **Database Notification** (`Invoice_Added`) storing the invoice ID, notification title, and creator name.
- The header notification bell displays unread counts, relative timestamps (`diffForHumans()`), a **"Mark All as Read"** action, and polls every **5 seconds** via jQuery `.load()` to surface new notifications without a full page reload.

---

## Technical Architecture & Highlights

- **Laravel 12 Streamlined Structure**: Middleware aliases and routing hooks are configured declaratively in `bootstrap/app.php`, with domain routes cleanly separated into `routes/web.php`, `routes/invoice.php`, and `routes/auth.php`.
- **Relational Integrity & Cascading Cleanup**: Foreign key constraints with `cascadeOnDelete()` connect `sections`, `products`, `invoices`, `invoices_details`, and `invoices_attachments`, complemented by explicit storage cleanup on permanent invoice deletion.
- **Normalized Audit History**: Separating `invoices` from `invoices_details` preserves a full chronological log of payment status transitions per user.
- **Server-Side Validation with Localized Messages**: Form inputs and uploaded file MIME types are validated with custom Arabic feedback messages.

---

## Technology Stack

### Application Code Written in This Project
| Layer | Technologies & Languages |
| :--- | :--- |
| **Backend** | PHP 8.2, Laravel 12 (Controllers, Eloquent Models, Custom Middleware, Notifications, Exports, Migrations, Seeders) |
| **Templating & Markup** | Laravel Blade, HTML5 |
| **Styling** | CSS3, Bootstrap 4 RTL (Valex Admin Layout), `@media print` styles, Tailwind CSS (Auth/Breeze views) |
| **Frontend Logic** | JavaScript, jQuery, AJAX (dependent dropdowns, live notification polling, dynamic VAT calculation, print DOM handling) |
| **Database** | SQL (SQLite default for local development; MySQL/PostgreSQL compatible via Laravel migrations) |

### Key Ecosystem Packages Integrated
- **`spatie/laravel-permission`** — Role and permission management (`HasRoles` trait on `User`, permission middleware, `@can` directives).
- **`maatwebsite/excel`** — Spreadsheet generation via `App\Exports\InvoicesExport`.
- **`icehouse-ventures/laravel-chartjs`** — Server-configured Chart.js bar and pie charts on the dashboard.
- **`laravel/breeze`** & **`pestphp/pest`** — Authentication scaffolding and feature/unit test runner.

---

## Database Schema

```mermaid
erDiagram
    USERS ||--o{ SECTIONS : creates
    USERS ||--o{ INVOICES_DETAILS : records
    USERS ||--o{ INVOICES_ATTACHMENTS : uploads
    SECTIONS ||--o{ PRODUCTS : contains
    SECTIONS ||--o{ INVOICES : categorizes
    PRODUCTS ||--o{ INVOICES : billed_in
    INVOICES ||--o{ INVOICES_DETAILS : has_history
    INVOICES ||--o{ INVOICES_ATTACHMENTS : has_files

    USERS {
        bigint id PK
        string name
        string email UK
        string status
        text roles_name
    }
    SECTIONS {
        bigint id PK
        bigint user_id FK
        string section_name
        text description
    }
    PRODUCTS {
        bigint id PK
        bigint section_id FK
        string product_name
        text description
    }
    INVOICES {
        bigint id PK
        bigint section_id FK
        bigint product_id FK
        string invoice_number
        date invoice_date
        date due_date
        decimal amount_collection
        decimal amount_commission
        decimal discount
        string rate_vat
        decimal value_vat
        decimal total
        string status
        int value_status
        date payment_Date
        timestamp deleted_at
    }
    INVOICES_DETAILS {
        bigint id PK
        bigint invoice_id FK
        bigint user_id FK
        bigint section_id FK
        string invoice_number
        string status
        int value_status
        date payment_date
    }
    INVOICES_ATTACHMENTS {
        bigint id PK
        bigint invoice_id FK
        bigint user_id FK
        string invoice_number
        string file_name
    }
```

---

## Routes & Modules Overview

| Module | Controller / Middleware | Key Endpoints |
| :--- | :--- | :--- |
| **Dashboard** | `HomeController` | `GET /`, `GET /dashboard` |
| **Invoices** | `InvoiceController` | Resource `invoices` (`withTrashed` for `update`/`destroy`), `GET /paid_invoices`, `GET /unpaid_invoices`, `GET /partial_paid_invoices`, `GET /archived_invoices` |
| **Status & Print** | `InvoiceController` | `GET/POST /status/{invoice}`, `GET /print/{invoice}`, `GET /invoices/export` |
| **AJAX Lookup** | `InvoiceController` | `GET /section/{section}` |
| **Attachments** | `InvoicesAttachmentsController` | `POST /attachments/store`, `GET /view_file/{file_name}`, `GET /download/{file_name}`, `POST /delete_file` |
| **Reports** | `InvoiceController`, `CustomerController` | `GET /invoices_report`, `POST /search_invoices`, `GET /customers_report`, `POST /search_customers` |
| **Catalog** | `SectionController`, `ProductController` | Resource `sections`, Resource `products` |
| **Users & RBAC** | `UserController`, `RoleController` | Resource `users`, Resource `roles` |
| **Account Guard** | `ActiveUser` (`active`) | Enforces `status === 'مفعل'` across protected routes |

---

## Local Setup & Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & npm
- SQLite (default) or MySQL/PostgreSQL

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd Invoices
   ```

2. **Install dependencies & configure environment**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run migrations and seed roles, permissions, and the initial admin user**
   ```bash
   php artisan migrate --seed
   ```
   > **Note:** `DatabaseSeeder` executes `CreateAdminUserSeeder` and `PermissionTableSeeder`.
   > Default local development super-admin account:
   > - **Email:** `Admin@owner.com`
   > - **Password:** `123456789`

4. **Create the storage symbolic link** (required for viewing/downloading invoice attachments)
   ```bash
   php artisan storage:link
   ```

5. **Build frontend assets and start the development server**
   ```bash
   npm install
   npm run build
   php artisan serve
   ```
   Or run the concurrent development script (server, queue worker, and Vite):
   ```bash
   composer run dev
   ```

6. **Run the test suite**
   ```bash
   php artisan test
   ```

---

## Project Structure

```text
app/
├── Exports/                # Excel export class (InvoicesExport)
├── Http/
│   ├── Controllers/        # Invoice, Customer, Section, Product, Attachment, Role, User, Home controllers
│   ├── Middleware/         # Custom ActiveUser status enforcement middleware
│   └── Requests/           # Auth & Profile form requests
├── Models/                 # Invoice (SoftDeletes), invoices_details, invoices_attachments, Product, Section, User
└── Notifications/          # Email (AddInvoice) & Database (Invoice_Added) notifications
bootstrap/
└── app.php                 # Laravel 12 routing and middleware alias configuration
database/
├── factories/              # Model factories
├── migrations/             # Schema definitions for invoices, details, attachments, sections, products, RBAC, notifications
└── seeders/                # PermissionTableSeeder & CreateAdminUserSeeder
resources/
└── views/                  # RTL Arabic Blade views (dashboard, invoices, reports, sections, products, users, roles, layouts)
routes/
├── web.php                 # Core authenticated routes (dashboard, reports, attachments, sections, products, users, roles)
├── invoice.php             # Invoice CRUD, status filters, print, export, AJAX section-product lookup, notifications
└── auth.php                # Authentication routes
```

---

## License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).
