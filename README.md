<p align="center">
  <img src="docs/assets/banner.svg" alt="BookingHub — multi-tenant booking & appointment SaaS" width="100%">
</p>

<p align="center">
  <b>One platform. Many businesses. Zero double-bookings.</b><br>
  Your own booking page, staff calendars, payments, reminders and live chat in one Laravel SaaS.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white" alt="MySQL 8">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=black" alt="Alpine.js">
  <img src="https://img.shields.io/badge/WebSockets-Laravel_Reverb-5b3df5" alt="Laravel Reverb">
  <img src="https://img.shields.io/badge/tests-PHPUnit-3C9CD7" alt="PHPUnit">
</p>

<p align="center">
  <a href="#-the-problem">Problem</a> •
  <a href="#-the-solution">Solution</a> •
  <a href="#-key-features">Features</a> •
  <a href="#-tech-stack">Tech Stack</a> •
  <a href="#-architecture">Architecture</a> •
  <a href="#-getting-started">Getting Started</a> •
  <a href="#-demo-accounts">Demo</a> •
  <a href="#-roadmap">Roadmap</a>
</p>

---

## 📌 Overview

**BookingHub** is a **multi-tenant Booking & Appointment SaaS** built with Laravel. Salons, clinics, gyms, spas, tutors and mechanics can sign up, publish their own booking page, and let customers book online any time.

Each business runs in its own isolated space with its own services, staff, working hours, bookings, payments and reviews. The platform owner (super admin) manages every business from one dashboard, sells subscription plans, and runs a public **marketplace** where customers can find businesses.

---

## ❗ The Problem

Most small service businesses still take bookings by **phone, WhatsApp or a paper diary**. That leads to:

| Pain point | Real-world impact |
|---|---|
| 📞 **Manual booking** | Staff spend hours answering calls and messages instead of serving customers. |
| ⛔ **Double-bookings** | Two people get the same time slot, causing angry customers and lost trust. |
| 👻 **No-shows** | Without reminders, customers forget appointments and the slot earns nothing. |
| 🕐 **Closed after hours** | Customers who want to book at 11 PM can't, so they go to a competitor. |
| 🧾 **Scattered tools** | Separate apps for calendar, payments, invoices and chat that don't talk to each other. |
| 🔒 **SaaS needs isolation** | A platform serving many businesses must make sure one business **never** sees another's data. |

## ✅ The Solution

BookingHub puts all of this into one platform:

- **A public booking page for every business.** Customers pick a service, see **only the slots that are really free**, and book in under a minute, as a guest or logged in.
- **A real availability engine.** It combines business hours, staff hours, holidays, blocked time, buffers and existing bookings, so the slots it shows are slots that can actually be booked.
- **Double-booking protection at the database level.** Each booking is written inside a transaction with row-level locking (`SELECT … FOR UPDATE`) and the conflict is checked again before saving. If two people click the same slot at the same moment, only one of them gets it.
- **Automatic reminders** by email and SMS about 24 hours before each appointment to cut no-shows.
- **Payments, PDF invoices, real-time chat and reviews** built into the same system.
- **Strict multi-tenant isolation** through a global Eloquent scope, with automated tests that check it.

---

## ✨ Key Features

### 👥 Four roles, four dashboards
| Role | What they can do |
|---|---|
| **Super Admin** | Manage all businesses, approve or suspend them, create subscription plans, view platform analytics, **impersonate** a business owner for support. |
| **Business Owner** | Onboarding wizard, manage services (price, duration, buffers), invite staff, set working hours, manage bookings, see revenue charts. |
| **Staff** | Personal schedule for the day, mark appointments as completed. |
| **Customer** | Book, view and cancel appointments, chat with the business, leave reviews. |

### 📅 Booking & availability
- Live slot generation for each service, staff member and date
- Business hours ∩ staff hours, minus holidays and blocked time, plus extra hours
- Before and after **buffers** for each service (e.g. 10 min cleanup after a haircut)
- Minimum lead time and configurable slot length
- **Timezone-aware**: stored in UTC, shown in the business's local time
- Guest checkout or logged-in booking
- Confirmation page with confetti 🎉 and a downloadable **`.ics` calendar file**

### 🔔 Notifications & communication
- Queued **email** confirmations, cancellations and reminders
- **SMS** reminders through a custom notification channel (Twilio driver, or a log driver for development)
- In-app **notification bell** with live updates over WebSockets
- **Real-time chat** between customers and businesses with typing indicators (Laravel Reverb + Echo)

### 💳 Payments & billing
- Pluggable **payment gateway layer** (Stripe, PayPal, Razorpay, Manual) using the Strategy pattern
- **Idempotent webhooks**: if a gateway sends the same webhook twice, the payment is still recorded only once
- Automatic **PDF invoice** generation (dompdf)
- SaaS **subscription plans** for businesses (Laravel Cashier / Stripe) with a free trial
- Per-business gateway credentials **stored encrypted**

### 🌍 Platform & UX
- Public **marketplace** with search and category filters
- **Reviews and star ratings**, only allowed after a completed booking
- **Light/dark mode**, responsive design, smooth animations (GSAP + AOS)
- **i18n**: English and Urdu with automatic **RTL** layout
- Analytics charts (Chart.js), audit log (spatie/activitylog), rate-limited auth

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | Laravel 13, PHP 8.3+ |
| **Database** | MySQL 8 (SQLite in-memory for tests) |
| **Frontend** | Blade, Tailwind CSS, Alpine.js, vanilla JS |
| **Animation / Charts** | GSAP, AOS, Chart.js |
| **Real-time** | Laravel Reverb (WebSockets), Laravel Echo |
| **Queues & Scheduling** | Laravel Queues (database driver), Task Scheduler |
| **Auth & Permissions** | Custom auth flow, spatie/laravel-permission, Socialite (Google), Sanctum |
| **Payments** | Laravel Cashier (Stripe), custom PayPal / Razorpay / Manual drivers |
| **Other** | dompdf (invoices), Twilio SDK (SMS), spatie/activitylog, Google2FA |
| **Quality** | PHPUnit, Laravel Pint |

> 💡 The UI loads Tailwind, Alpine and the other front-end libraries from a CDN, so **no Node.js build step is needed** to run the app. Vite is included only as an optional production asset pipeline.

---

## 🏗 Architecture

```mermaid
flowchart LR
    C[Customer] -->|picks a slot| BP[Public Booking Page]
    BP -->|AJAX| SG[SlotGenerator]
    SG --> CC[ConflictChecker]
    BP -->|submit| CB[CreateBooking Action]
    CB -->|DB transaction + lockForUpdate| DB[(MySQL)]
    CB --> Q[[Queue]]
    Q --> M[Email]
    Q --> S[SMS]
    Q --> I[PDF Invoice]
    Q --> R[Reverb / WebSockets]
    R --> N[Live bell + Chat]
    SCH[Scheduler] -->|every 15 min| Q
    PG[Stripe / PayPal / Razorpay] -->|webhook| WH[Idempotent Webhook Controller]
    WH --> DB
```

### How multi-tenancy works
All businesses share **one database**. Every tenant-owned table has a `business_id` column.

1. The `EnsureTenantScope` middleware works out the current business and stores it in `TenantContext`.
2. Models that use the `BelongsToBusiness` trait get a global `BusinessScope`, so **every query is filtered** to the current tenant automatically.
3. The same trait **fills in `business_id`** when a record is created, so developers can't forget it.
4. `TenantIsolationTest` checks that one tenant can never read another tenant's rows.

### Project structure
```
app/
├── Actions/Booking/          # CreateBooking (locking + conflict recheck), Reschedule, Cancel
├── Services/
│   ├── Availability/         # SlotGenerator (the engine) + ConflictChecker (overlap maths)
│   ├── Payments/             # Gateway interface + Stripe/PayPal/Razorpay/Manual drivers
│   └── Sms/                  # SMS interface + Twilio/Log drivers
├── Scopes/BusinessScope.php  # Global tenant scope
├── Support/TenantContext.php # Runtime tenant state
├── Models/Concerns/          # BelongsToBusiness trait
├── Notifications/            # Booking confirmed / cancelled / reminder, new message, SMS channel
├── Jobs/                     # SendBookingReminder, GenerateInvoice
├── Events/                   # MessageSent, UserTyping (broadcast)
└── Http/
    ├── Controllers/          # Public, Auth, Customer, Business, Staff, Admin, Webhooks
    └── Middleware/           # EnsureTenantScope, EnsureRole, SetLocale
resources/views/              # Blade: marketing, auth, 4 dashboards, booking flow, chat, emails
database/                     # Migrations + seeders (roles, permissions, demo marketplace)
tests/                        # Unit + Feature tests
```

### Engineering decisions
- 💰 **Money is stored as integers** (minor units, e.g. cents) to avoid floating-point rounding errors.
- 🕐 **All times are stored in UTC** and converted to the business or customer timezone for display.
- 🔁 **Webhooks are idempotent**, enforced by a unique `(gateway, gateway_ref)` constraint.
- ⚡ **Slow work runs on the queue** (mail, SMS, PDFs, broadcasts), so web requests stay fast.
- 🧩 **Strategy pattern** for payment and SMS providers: adding a new provider means adding one driver class.
- 🎯 **Action classes** keep booking logic out of controllers, so it is reusable and testable.

---

## 🚀 Getting Started

### Requirements
- PHP **8.3+** with `mbstring`, `openssl`, `pdo_mysql`, `bcmath`, `ctype`, `fileinfo`, `tokenizer`, `xml`, `gd`
- Composer 2
- MySQL 8 (or MariaDB 10.6+)
- *(Optional)* [Mailpit](https://github.com/axllent/mailpit) to view outgoing emails locally
- *(Optional)* Node.js 18+ only if you want to compile assets with Vite

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/<your-username>/bookinghub.git
cd bookinghub

# 2. Install PHP dependencies
composer install

# 3. Create your environment file and app key
cp .env.example .env
php artisan key:generate

# 4. Create an empty MySQL database, then set DB_* values in .env
#    CREATE DATABASE bookinghub;

# 5. Run migrations and seed demo data
php artisan migrate --seed

# 6. Make uploaded files and invoices publicly accessible
php artisan storage:link

# 7. Start the app
php artisan serve
```

Open **http://localhost:8000** 🎉

### Background workers
Emails, SMS, reminders, invoices and live updates run in the background. Run each of these in its own terminal:

```bash
php artisan queue:work      # processes emails, SMS, invoices and reminders
php artisan schedule:work   # sends 24h reminders and auto-completes past bookings
php artisan reverb:start    # WebSocket server for live chat and notifications (optional)
```

> Without Reverb running, the app still works fully. Chat and notifications just won't update live.

---

## 🔑 Demo Accounts

`php artisan migrate --seed` creates a working demo marketplace with **3 businesses**, staff, services, working hours, bookings and reviews.

**Password for all accounts: `password`**

| Role | Email |
|---|---|
| 🛡 Super Admin | `admin@bookinghub.test` |
| 💇 Business Owner (Salon) | `salon.owner@bookinghub.test` |
| 🩺 Business Owner (Clinic) | `clinic.owner@bookinghub.test` |
| 🏋️ Business Owner (Gym) | `gym.owner@bookinghub.test` |
| 🙋 Customer | `customer@bookinghub.test` |

Staff logins are printed in the console after seeding.

---

## 📸 Screenshots

<!--
  Add your screenshots to docs/screenshots/ and uncomment this block.

<p align="center">
  <img src="docs/screenshots/home.png" width="49%" alt="Landing page">
  <img src="docs/screenshots/booking.png" width="49%" alt="Booking flow">
</p>
<p align="center">
  <img src="docs/screenshots/business-dashboard.png" width="49%" alt="Business dashboard">
  <img src="docs/screenshots/admin-dashboard.png" width="49%" alt="Admin dashboard">
</p>
-->

> Screenshots coming soon.

---

## 🧪 Testing

Tests run against an **in-memory SQLite** database, so MySQL isn't needed to run them.

```bash
php artisan test
```

| Test | What it proves |
|---|---|
| `Unit/ConflictCheckerTest` | Overlap and buffer logic, the core of the booking engine |
| `Feature/TenantIsolationTest` | One business can **never** access another business's data |
| `Feature/PublicPagesTest` | Public pages (home, pricing, marketplace, login) load correctly |

Code style is enforced with **Laravel Pint**: `./vendor/bin/pint`

---

## ⚙️ Configuration

All settings live in `.env` (see [`.env.example`](.env.example)):

| Area | Keys |
|---|---|
| Database | `DB_*` |
| Mail | `MAIL_*` (defaults to Mailpit on `localhost:1025`) |
| Real-time | `BROADCAST_CONNECTION=reverb`, `REVERB_*` |
| Payments | `STRIPE_*`, `PAYPAL_*`, `RAZORPAY_*` |
| SMS | `SMS_DRIVER=log` or `twilio`, `TWILIO_*` |
| Google login | `GOOGLE_*` |
| Free trial | `BOOKINGHUB_TRIAL_DAYS` |

---

## 🗺 Roadmap

- [x] Multi-tenant architecture with automated isolation tests
- [x] Availability engine with double-booking protection
- [x] Four role-based dashboards
- [x] Email, SMS and in-app notifications
- [x] Real-time chat
- [x] PDF invoices and idempotent payment webhooks
- [x] English / Urdu (RTL) localisation
- [ ] Complete live charge calls for Stripe, PayPal and Razorpay (the gateway layer and webhooks are ready)
- [ ] Google Calendar two-way sync
- [ ] REST API and mobile app
- [ ] Waitlist and recurring appointments

---

## 🚢 Production Checklist

1. Set `APP_ENV=production`, `APP_DEBUG=false` and the real `APP_URL`
2. Add live payment and SMS (`SMS_DRIVER=twilio`) credentials
3. Run Reverb behind TLS for live features
4. Run `queue:work` under Supervisor and `schedule:run` via cron
5. Replace the template `/terms` and `/privacy` pages with legally reviewed text
6. Cache everything: `php artisan config:cache && php artisan route:cache && php artisan view:cache`

---

## 📄 License

This project is proprietary. All rights reserved. Contact the author to ask about use or licensing.

---

<p align="center">
  <img src="docs/assets/logo.svg" width="56" alt="BookingHub logo"><br>
  <sub>Built with ❤️ using Laravel</sub><br>
  <sub>⭐ If you found this project interesting, consider giving it a star!</sub>
</p>
