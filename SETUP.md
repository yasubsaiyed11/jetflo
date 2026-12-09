# Jetflo Valve Engineering — complete Laravel 12 project

## First time
```
composer install
(create empty MySQL database "jetflo", check DB_* in .env)
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
## If you already installed an earlier version
```
php artisan migrate
php artisan config:clear
```
(no new seed data is required for this round)

## Demo logins (password for all: `password`)
Super Admin super@jetflo.test (/admin/login) · Limited Admin admin@jetflo.test · Engineer engineer@jetflo.test (/engineer/login) · Purchaser amit@acmepumps.test (/login)

## What's new this round
- **Purchased valves become "My Valves":** when an order's payment is **Paid**, Admin → Orders shows a **"Deliver valves"** button (Super Admin, or a Limited Admin with the permission below). Clicking it tags the order as Delivered and creates a tracked valve record for each item, linked to that customer and that order. It then appears on the customer's **My Valves & Alerts** page with the order reference, delivery date and warranty — it isn't shown there before that step, even if the order is placed and paid.
- **"My Valves" now sits above "My Alerts"** on the purchaser's account page, with richer, real-life details: product photo, valve code, order reference and delivery date (or "Supplied by Jetflo Engineers" for valves added directly by admin), location, health, next maintenance and warranty status, plus a "Request service" button per valve.
- **New permission — "Can manage customer valves, alerts & maintenance":** Super Admin always has it. A Limited Admin only gets it if granted. Toggle it in **Admin → Permissions** (a live on/off switch per Limited Admin) or from that user's Edit screen in **Admin → Users**. Without it, a Limited Admin cannot create alerts/maintenance or tag orders as delivered — those routes now return a 403 with an explanation.
- **Admin → Assets** list now shows a **Source** column (*supplied* = added directly by admin, *purchased* = created from a paid order), so you can tell at a glance how each valve entered the system.
- Config additions in `.env`: `MAINTENANCE_CYCLE_DAYS` (default 180 — gap until a newly delivered valve's first scheduled maintenance) and `WARRANTY_DAYS` (default 365). Adjust these to your real warranty/service policy.

## Try it
1. Log in as Super Admin → Admin → Orders → find `ORD-DEMO-1001` (already marked Paid) → click **Deliver valves**.
2. Log in as that order's customer (amit@acmepumps.test) → **My Valves & Alerts** in the profile menu → the purchased valve now appears above the alerts table.
3. As Super Admin, go to Admin → Permissions and toggle a Limited Admin's access off, then log in as that Limited Admin and try Admin → Alerts → Create alert — it should be blocked.

## Carried over from previous rounds
- GST-aware product-detail email, buyer's-guide section on product pages, home slider, client logos, certificates, maintenance reminder emails, Razorpay payment + receipts. See prior notes if needed; all `.env` settings (`MAIL_*`, `COMPANY_*`, `RAZORPAY_*`) still apply.
