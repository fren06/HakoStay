# CLAUDE.md — HakoStay Project Context

> This file gives Claude Code full context about the HakoStay system.
> Read this before doing anything. Every decision you make must align with what is described here.

---

## 1. WHAT IS HAKOSTAY

HakoStay is a **web-based Hotel Reservation and Room Booking Management System** built for **Hako Village**, a chain hotel in **Educity, Johor Bahru, Malaysia**.

It replaces:
- An existing third-party Property Management System (PMS) that had no guest history, no unified dashboard, and incomplete data backup
- A disconnected external Maintenance Management System (MMS)

The system solves 7 problems found during stakeholder interviews:
1. No guest history was retained
2. Maintenance was handled by a separate external app
3. No automated guest communications
4. Refunds took up to 1 month
5. Incomplete data backup (Excel exports missing data)
6. No unified booking dashboard
7. Service requests required manual logging

---

## 2. TECH STACK

| Layer | Technology |
|---|---|
| Backend framework | Laravel 11 (PHP 8.2) |
| Additional backend | Python 3.x (automated emails + background jobs) |
| Database | MySQL 8.x |
| Frontend | Blade templates + HTML + CSS + JavaScript (no React/Vue) |
| CSS framework | Tailwind CSS |
| Local dev server | Laragon or XAMPP |
| Package manager (PHP) | Composer |
| Package manager (JS) | npm |
| Version control | Git + GitHub |
| Email service | Mailgun (via SMTP, configured in .env) |

**Architecture:** 3-tier web application (Client → Application → Data)
- Client layer: web browser
- Application layer: Apache/Nginx + Laravel + Python
- Data layer: MySQL

---

## 3. PROJECT STRUCTURE

```
hakostay/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── BookingController.php
│   │   │   ├── RoomController.php
│   │   │   ├── GuestController.php
│   │   │   ├── CheckInController.php
│   │   │   ├── CheckOutController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── MaintenanceController.php
│   │   │   ├── ReportController.php
│   │   │   ├── AuditController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Guest.php
│   │   ├── RoomType.php
│   │   ├── Room.php
│   │   ├── Booking.php
│   │   ├── Payment.php
│   │   ├── MaintenanceIssue.php
│   │   └── AuditTrail.php
│   └── Services/
│       ├── EmailService.php       ← triggers Python email scripts
│       ├── RoomSuggestionService.php
│       └── AuditService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── guest/
│       │   ├── reservation.blade.php
│       │   ├── confirmation.blade.php
│       │   ├── pre-checkin.blade.php
│       │   └── payment.blade.php
│       ├── frontdesk/
│       │   ├── dashboard.blade.php
│       │   ├── checkin.blade.php
│       │   ├── checkout.blade.php
│       │   ├── manage-booking.blade.php
│       │   └── room-status.blade.php
│       ├── housekeeping/
│       │   ├── dashboard.blade.php
│       │   └── maintenance.blade.php
│       ├── management/
│       │   ├── dashboard.blade.php
│       │   ├── reports.blade.php
│       │   └── audit-trail.blade.php
│       ├── admin/
│       │   └── users.blade.php
│       └── layouts/
│           ├── app.blade.php       ← staff layout (with dark sidebar)
│           └── guest.blade.php     ← guest layout (full-page, no sidebar)
├── routes/
│   └── web.php
├── python/
│   ├── send_email.py              ← email automation scripts
│   └── requirements.txt
└── .env
```

---

## 4. DATABASE SCHEMA (8 Tables)

### users
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR(100) | |
| email | VARCHAR(100) UNIQUE | used for login |
| password | VARCHAR(255) | bcrypt hashed |
| role | ENUM('admin','front_desk','housekeeping','management') | drives RBAC |
| created_at | DATETIME | |
| updated_at | DATETIME | |

### guests
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| name | VARCHAR(100) | |
| email | VARCHAR(100) | for automated emails |
| phone | VARCHAR(20) | |
| ic_number | VARCHAR(20) | required for check-in |
| address | VARCHAR(255) | |
| created_at | DATETIME | |

### room_types
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| type_name | VARCHAR(50) | Hotel Room / Apartment / Apatel |
| description | TEXT | |
| price_per_night | DECIMAL(10,2) | |
| capacity | INT | max guests |

### rooms
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| room_number | VARCHAR(10) | |
| room_type_id | INT FK → room_types.id | |
| floor | INT | |
| status | ENUM('occupied','vacant_clean','vacant_dirty','maintenance') | live status |
| updated_at | DATETIME | |

### bookings
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| guest_id | INT FK → guests.id | |
| room_id | INT FK → rooms.id | |
| check_in_date | DATE | |
| check_out_date | DATE | |
| booking_status | ENUM('confirmed','checked_in','checked_out','cancelled') | |
| booking_source | VARCHAR(50) | website / email / phone / OTA |
| total_amount | DECIMAL(10,2) | |
| created_by | INT FK → users.id | staff who created it |
| created_at | DATETIME | |
| updated_at | DATETIME | |

### payments
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| booking_id | INT FK → bookings.id | one-to-one |
| amount | DECIMAL(10,2) | |
| payment_method | VARCHAR(50) | online banking / digital wallet |
| payment_status | ENUM('pending','completed','refunded') | |
| payment_date | DATETIME | |

### maintenance_issues
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| room_id | INT FK → rooms.id | |
| reported_by | INT FK → users.id | |
| issue_description | TEXT | |
| status | ENUM('pending','in_progress','resolved') | |
| reported_at | DATETIME | |
| resolved_at | DATETIME NULLABLE | null until resolved |

### audit_trail
| Column | Type | Notes |
|---|---|---|
| id | INT PK AUTO_INCREMENT | |
| user_id | INT FK → users.id | staff who did the action |
| action | VARCHAR(100) | e.g. "created booking", "updated room status" |
| table_affected | VARCHAR(50) | |
| record_id | INT | ID of the affected record |
| old_value | TEXT NULLABLE | before state |
| new_value | TEXT NULLABLE | after state |
| timestamp | DATETIME | |

---

## 5. USER ROLES & ACCESS (RBAC)

There are 5 user types. Use Laravel middleware to enforce this.

### Guest (unauthenticated or guest session)
- `/reservation` — Make a Reservation
- `/reservation/confirmation` — Booking Confirmation
- `/pre-checkin` — Online Pre Check-In
- `/payment` — Make Reservation Payment

### Front Desk (role: front_desk)
- `/frontdesk/dashboard` — Front Desk Dashboard
- `/frontdesk/checkin` — Record Check-In
- `/frontdesk/checkout` — Record Check-Out
- `/frontdesk/bookings` — Manage Booking
- `/frontdesk/room-status` — View Live Room Status

### Housekeeping (role: housekeeping)
- `/housekeeping/dashboard` — Housekeeping Dashboard
- `/housekeeping/room-status` — View Live Room Status (shared)
- `/housekeeping/maintenance` — Log Maintenance Issue

### Management (role: management)
- `/management/dashboard` — Management Dashboard
- `/management/reports` — Generate Reservation Report
- `/management/audit` — View Audit Trail

### Admin (role: admin)
- `/admin/users` — Manage User Accounts
- Admin also has access to all management routes

**Rule:** After login, redirect each role to their respective dashboard. A front_desk user trying to access `/management/dashboard` must get a 403.

---

## 6. FEATURES & BUSINESS LOGIC

### FR-01: Reservation & Booking Management
- Bookings can be created from website, email, or phone
- No two bookings for the same room can overlap on dates (enforce this in BookingController)
- When a booking is created, room status does NOT change yet (only changes at check-in)
- Booking reference number = booking `id` zero-padded to 6 digits (e.g. #000042)

### FR-02: Automated Room Suggestion
- When guest searches, suggest the best available room based on:
  1. Room type matches guest's preference
  2. Dates are fully available (no overlapping confirmed/checked_in bookings)
  3. Capacity >= number of guests
- Highlight the top suggestion with a "Recommended for you" badge on the results page
- Logic lives in `RoomSuggestionService.php`

### FR-03: Live Room Status
- Room statuses: `occupied`, `vacant_clean`, `vacant_dirty`, `maintenance`
- Status changes:
  - Check-in → `occupied`
  - Check-out → `vacant_dirty`
  - Maintenance logged → `maintenance`
  - Housekeeping marks clean → `vacant_clean`
- The live room status map groups rooms by floor and colour-codes each tile

### FR-04: Check-In & Check-Out
- **Check-In**: requires booking_status = `confirmed`, sets it to `checked_in`, sets room to `occupied`, sends welcome email
- **Check-Out**: requires booking_status = `checked_in`, sets it to `checked_out`, sets room to `vacant_dirty`, sends farewell email
- **Online Pre-Check-In**: guest-side, validates booking number, saves personal details to guest record, marks pre_checkin = true on booking (add this column)

### FR-05: Automated Guest Communications
- All emails triggered via `EmailService.php` which calls `python/send_email.py`
- **Booking confirmation email** → triggered when booking is created
- **Welcome email** → triggered on check-in (Record Check-In)
- **Farewell + feedback form email** → triggered on check-out (Record Check-Out)
- **Payment receipt email** → triggered when payment status becomes `completed`
- Email templates stored in `python/templates/`

### FR-06: Billing & Payment
- Guest folio = sum of all charges for a booking
- Payment is recorded as a single Payment record linked to the booking
- When payment_status becomes `completed`, trigger receipt email automatically
- If payment fails, do NOT update payment_status — keep as `pending`

### FR-07: Maintenance Logging
- Any staff can log a maintenance issue
- When logged: save MaintenanceIssue AND update room status to `maintenance` in the same DB transaction
- When resolved: update maintenance_issue status to `resolved`, set resolved_at = now(), update room status to `vacant_dirty`

### FR-08: Role-Based Dashboards
- Each role sees a different dashboard view
- Front Desk Dashboard shows: today's arrivals, today's departures, occupied count, available count
- Housekeeping Dashboard shows: rooms needing cleaning (vacant_dirty), active maintenance issues
- Management Dashboard shows: live occupancy %, today's revenue, today's arrivals/departures, charts

### FR-09: Management Reporting
- Report filters: date range, room type, booking source, booking status
- Report output: table of bookings with totals at bottom
- Print button uses `window.print()` on the report view

### FR-10: Audit Trail
- Log every CREATE, UPDATE, DELETE on: bookings, payments, rooms, maintenance_issues, users
- Use an `AuditService::log($userId, $action, $table, $recordId, $oldValue, $newValue)` method
- Call this service from every controller method that writes to the database
- Management can filter audit trail by date range, staff member, or action type

---

## 7. UI SCREENS (15 total)

These screens already have HTML mockups. Match the layout and functionality of each:

| # | Screen | Route | Role |
|---|---|---|---|
| 1 | Login | `/login` | All |
| 2 | Make a Reservation | `/reservation` | Guest |
| 3 | Booking Confirmation | `/reservation/confirm` | Guest |
| 4 | Online Pre Check-In | `/pre-checkin` | Guest |
| 5 | Reservation Payment | `/payment/{booking_id}` | Guest |
| 6 | Front Desk Dashboard | `/frontdesk/dashboard` | front_desk |
| 7 | Record Check-In | `/frontdesk/checkin` | front_desk |
| 8 | Record Check-Out | `/frontdesk/checkout` | front_desk |
| 9 | Manage Booking | `/frontdesk/bookings` | front_desk |
| 10 | Live Room Status Map | `/frontdesk/room-status` | front_desk + housekeeping |
| 11 | Housekeeping Dashboard | `/housekeeping/dashboard` | housekeeping |
| 12 | Log Maintenance Issue | `/housekeeping/maintenance` | housekeeping |
| 13 | Management Dashboard | `/management/dashboard` | management + admin |
| 14 | Generate Reservation Report | `/management/reports` | management + admin |
| 15 | Manage User Accounts | `/admin/users` | admin |

**Design rules (apply to ALL screens):**
- Primary colour: `#1E3A5F` (navy blue) — headers, sidebar, buttons
- Background: `#FFFFFF` (white)
- Accent: `#E8651A` (orange) — highlights, active states, badges
- All staff screens use a dark navy sidebar (left) + white content area (right)
- Guest screens use full-page layout — no sidebar
- Font: Inter or system-ui sans-serif
- All forms must have client-side validation before submission

---

## 8. LARAVEL CONVENTIONS FOR THIS PROJECT

- Use **Laravel Eloquent** for all DB queries — no raw SQL unless absolutely necessary
- Use **Form Request classes** for validation (not inline in controllers)
- Use **Route::middleware(['auth', 'role:front_desk'])** pattern for protecting routes
- Use **named routes** for all redirects (e.g. `route('frontdesk.dashboard')`)
- Use **session flash messages** for success/error feedback on form submissions
- The `AuditService::log()` must be called inside a `DB::transaction()` whenever multiple tables are updated together (e.g. check-in updates both booking and room)
- All timestamps use Malaysia timezone: `'timezone' => 'Asia/Kuala_Lumpur'` in `config/app.php`

---

## 9. PYTHON EMAIL SCRIPTS

- Location: `python/send_email.py`
- Called from `EmailService.php` using `exec()` or `Process`
- Pass data as JSON via stdin or command-line arguments
- Email types handled: `booking_confirmation`, `welcome`, `farewell`, `receipt`
- SMTP credentials loaded from `.env` via `python-dotenv`

---

## 10. SEQUENCE OF DEVELOPMENT

Build in this order to minimise dependency issues:
1. Migrations (all 8 tables)
2. Models + relationships
3. Seeders (room types, sample rooms, admin user)
4. Auth (login, logout, middleware)
5. Guest: Reservation → Confirmation → Payment
6. Front Desk: Check-In → Check-Out → Manage Booking → Room Status
7. Housekeeping: Maintenance Logging → Room Status
8. Management: Dashboard → Reports → Audit Trail
9. Admin: User Management
10. Python email integration
11. Audit trail wiring (add AuditService calls to all controllers)
