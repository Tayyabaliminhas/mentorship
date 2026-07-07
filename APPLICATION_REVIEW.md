# Application Review – SP25 (HR / Staff / Biodata / Attendance)

**Reviewed:** Jan 2025 · **Stack:** Laravel 12, Vue 3, PrimeVue, Pinia, TanStack Query

---

## What the app does

- **HR / Staff:** Users, departments, designations, shifts, organizations, contracts, allowances, grades, job categories, certificates, health conditions, warnings, experiences.
- **Attendance:** SQL Server (eTime) integration via `AttendanceService`; shift-based Present/Absent/Late; staff attendance view and export.
- **Leaves:** Apply leave, staff leave (HOD/HR approve/reject), leave types/policies.
- **Biodata / Students:** Student records, institutes, programs, academic sessions, biodata dashboard with bar/pie charts.
- **Dashboard:** Role-based widgets at `/dashboard` (UsersInformation, TotalPresent/Absent, LeaveApplicantList, TodayOverviewGraph, MonthlyAttendanceReport, etc.); widget settings and reorder by position.
- **Auth & RBAC:** Laravel Fortify, Spatie Permission, impersonation, profile, activity logs.
- **Other:** Broadcasts, applications, groups, settings, documents, notifications.

---

## Tech stack

| Layer      | Tech |
|-----------|------|
| Backend   | Laravel 12, PHP 8.2/8.3, PostgreSQL, SQL Server (ODBC for attendance) |
| Frontend  | Vue 3, Vue Router, Pinia, TanStack Vue Query, PrimeVue, Chart.js, Vite |
| Auth      | Laravel Fortify, Spatie Permission |
| Extras    | DomPDF, Maatwebsite Excel, Spatie Activity Log, Laravel Impersonate, Telnyx/Twilio |

---

## What’s in good shape

- **Routes:** `api/shifts` and other resource routes point to the correct controllers (no duplicate shift/IncomingPackage issue).
- **Dashboard:** `admin.dashboard` exists at `/dashboard`; permission redirect in `app.js` is correct.
- **User model:** Uses existing `Attendance` model; no references to missing Category/Program.
- **Widget pipeline:** WidgetController → `getWidgetData($identifier)` with dedicated methods per widget; frontend uses `useResourceQuery` and widget store; position-based ordering.
- **Attendance:** Centralized in `AttendanceService` (SQL Server logs + shift logic); used by attendance module, TodayOverviewGraph, TotalPresent/Absent, LeaveApplicantList, MonthlyAttendanceReport.
- **Structure:** Clear separation of API routes, Form Requests, Policies, Services; Vue modules per domain; composables and stores reused.

---

## Fix applied during review

- **`routes/web.php`:** Removed stray "Randy" text from the "Apply Leave Routes" comment block.

---

## Note on existing PROJECT_REVIEW.md

`PROJECT_REVIEW.md` describes a **Library Management System** (books, categories, BookController, IncomingPackageController). That does not match the current codebase (HR/Staff/Biodata/Attendance). Treat that document as legacy; this file reflects the current application.

---

## MCP servers (your setup)

- **cursor-ide-browser / cursor-browser-extension:** Browser automation for frontend testing.
- **project-0-sp25-laravel-boost:** Laravel-focused MCP with tools for routes, config, env, database schema/query, Tinker, logs, Artisan, docs search, etc.

You can use these for live checks (e.g. `list-routes`, `database-schema`, `read-log-entries`) and for testing the dashboard and widgets in the browser.

---

## Recommendations

1. **Security:** Keep secrets (DB, SQL Server, API keys) in `.env`; ensure `.env.example` is updated for any new variables (no secrets in example).
2. **Errors:** In widget/attendance code, avoid exposing raw exception messages to the client; log details and return generic messages.
3. **Tests:** Add feature/API tests for critical flows (e.g. leave approve/reject, widget data endpoints, attendance export).
4. **Docs:** Update README with current setup (PostgreSQL + SQL Server, queue, scheduler if used) and how to run seeders for widgets/roles.

---

## Summary

The application is a coherent **HR/Staff/Biodata/Attendance** system with a role-based dashboard, SQL Server attendance integration, and leave workflow. One small cleanup (stray "Randy" in `web.php`) was applied. The rest of the codebase is consistent; `PROJECT_REVIEW.md` is outdated and can be archived or replaced by this review.
