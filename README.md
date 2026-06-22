# فواتير عربي — Arabic RTL Invoicing App

A right-to-left Arabic invoice and quotation management web application built with Laravel 12.
Supports creating customers, issuing invoices or quotations with dynamic line items, live
client-side total preview, server-authoritative calculation, and PDF generation with correct
Arabic cursive shaping.

---

## Tech Stack

| Layer | Choice |
|---|---|
| Framework | Laravel 12 |
| Language | PHP 8.3 |
| Frontend | Blade + Alpine.js (CDN), Tailwind CSS (CDN) |
| Database | MySQL (utf8mb4 — required for Arabic) |
| PDF | mPDF with XB Riyaz Arabic font |
| Testing | PHPUnit via `php artisan test` |

---

## Requirements

- PHP 8.3+
- Composer
- MySQL 5.7+ or 8.x (utf8mb4 support required — SQLite will not work)
- A writable `storage/` directory

---

## Setup

```bash
git clone <repo-url>
cd laravel_erp

composer install

cp .env.example .env
php artisan key:generate
```

Open `.env` and set your database credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_erp
DB_USERNAME=root
DB_PASSWORD=
```

> **Important:** The MySQL database and connection must use `utf8mb4` charset so Arabic text
> stores and retrieves without mojibake. The default Laravel MySQL config already sets this;
> just make sure your MySQL server's default charset is also utf8mb4 (standard on MySQL 8+).

```bash
php artisan migrate:fresh --seed   # creates tables and seeds 3 sample customers
php artisan serve
```

The app is now running at **http://localhost:8000**.

---

## Key URLs

| URL | Purpose |
|---|---|
| `/invoices/create` | Create a new invoice or quotation |
| `/invoices` | All invoices — latest first |
| `/customers/create` | Add a new customer (redirects back to invoice form, pre-selected) |
| `/customers` | Customer list |
| `/invoices/{id}` | Invoice detail + PDF preview button |
| `/invoices/{id}/pdf` | PDF — streams inline in the browser tab |

---

## Architecture Notes

### Server-authoritative calculations
All money arithmetic lives in `app/Services/InvoiceCalculator.php`. The `store` action
**ignores any total/subtotal/grand_total fields that the browser might submit** and recomputes
everything from raw inputs (`quantity`, `unit_price`, `discount_percent`, `tax_percent`).

The Alpine.js live totals on the create form are for user preview only — they mirror the same
rounding formula (`Math.round(n * 100) / 100` at every step) so the preview matches what will
be persisted, but the server never trusts them.

### Rounding contract
Every intermediate money value is rounded to 2 decimal places *as it is produced*
(`round($x, 2)` in PHP, `Math.round(n * 100) / 100` in JS). Invoice totals are sums of
already-rounded line values. This makes server and client agree on every edge case.

### Validation & transaction safety
Invoice input is validated by `StoreInvoiceRequest` (Form Request). The `store` flow is wrapped
in `DB::transaction()` with `lockForUpdate()` on the invoice-number sequence query to prevent
duplicate invoice numbers under concurrent requests.

### PDF
Generated with [mPDF](https://mpdf.github.io/) using the bundled **XB Riyaz** Arabic font.
DomPDF was evaluated and rejected — it does not perform Arabic glyph shaping, causing letters
to render as disconnected glyphs instead of connected cursive. mPDF's `autoArabic` engine
handles the Unicode bidirectional algorithm and Arabic ligature joining correctly.

---

## Running Tests

```bash
php artisan test
```

Current suite: 4 tests, 22 assertions — all pass.

| Test | Description |
|---|---|
| `InvoiceCalculatorTest::two_line_invoice_totals` | Verifies standard two-line invoice produces correct per-line and grand totals |
| `InvoiceCalculatorTest::rounding_sensitive_discount` | Verifies `round()` is applied at each step, not accumulated |

---

## Seeded Sample Data

`php artisan migrate:fresh --seed` creates three customers:

| Name | الاسم |
|---|---|
| Al Noor Trading | شركة النور للتجارة |
| Al Fajr Foundation | مؤسسة الفجر |
| Mohammed Abdullah | محمد عبدالله |
