# Harborforge

In Lisbon, Harborforge runs Assembly Line Tracker as the daily book of the plant, from the first quote to the paid invoice.

![Dashboard of Harborforge](docs/screenshots/dashboard.svg)

Assembly Line Tracker is the manufacturing desk Harborforge runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0202`
- Three roles: owner, lead, and floor
- Sample rows that name Harborforge and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 302 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborforge uses Assembly Line Tracker to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0202`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborforge only.

## Books

### Assembly Line Tracker

Table `b0202_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Assembly Line Tracker record 1 · Elena Novak Harborforge · Harborforge · 3878.00
- Assembly Line Tracker record 2 · Jonas Vogel Harborforge · Harborforge · 3902.00
- Assembly Line Tracker record 3 · Ines Novak Harborforge · Harborforge · 3926.00
- Assembly Line Tracker record 4 · Hugo Vogel Harborforge · Harborforge · 3950.00

### Accounts · Assembly Line Tracker

Table `b0202_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Assembly Line Tracker party 1 · Greta Novak Harborforge · Harborforge · 3889.00
- Assembly Line Tracker party 2 · Luca Vogel Harborforge · Harborforge · 3913.00
- Assembly Line Tracker party 3 · Freya Novak Harborforge · Harborforge · 3937.00
- Assembly Line Tracker party 4 · Mateo Vogel Harborforge · Harborforge · 3961.00

### Money · Harborforge

Table `b0202_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Assembly Line Tracker cash 1 · Clara Novak Harborforge · Harborforge · 3900.00
- Assembly Line Tracker cash 2 · Soren Vogel Harborforge · Harborforge · 3924.00
- Assembly Line Tracker cash 3 · Petra Novak Harborforge · Harborforge · 3948.00
- Assembly Line Tracker cash 4 · Nolan Vogel Harborforge · Harborforge · 3972.00

### Crew · Lisbon

Table `b0202_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Assembly Line Tracker crew 1 · Elena Novak Harborforge · Harborforge · 3911.00
- Assembly Line Tracker crew 2 · Jonas Vogel Harborforge · Harborforge · 3935.00
- Assembly Line Tracker crew 3 · Ines Novak Harborforge · Harborforge · 3959.00
- Assembly Line Tracker crew 4 · Hugo Vogel Harborforge · Harborforge · 3983.00

### Suppliers · Assembly Line Tracker

Table `b0202_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Assembly Line Tracker supply 1 · Greta Novak Harborforge · Harborforge · 3922.00
- Assembly Line Tracker supply 2 · Luca Vogel Harborforge · Harborforge · 3946.00
- Assembly Line Tracker supply 3 · Freya Novak Harborforge · Harborforge · 3970.00
- Assembly Line Tracker supply 4 · Mateo Vogel Harborforge · Harborforge · 3994.00

### Diary · Harborforge

Table `b0202_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Assembly Line Tracker diary 1 · Clara Novak Harborforge · Harborforge · 3933.00
- Assembly Line Tracker diary 2 · Soren Vogel Harborforge · Harborforge · 3957.00
- Assembly Line Tracker diary 3 · Petra Novak Harborforge · Harborforge · 3981.00
- Assembly Line Tracker diary 4 · Nolan Vogel Harborforge · Harborforge · 4005.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Harborforge | manager@assembly-line-tracker.test | password | Money, crew, and suppliers |
| Jonas Vogel Harborforge | staff@assembly-line-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Assembly Line Tracker**. The first sample already there is “Assembly Line Tracker record 1 · Elena Novak Harborforge · Harborforge”.
3. The lead checks **Money · Harborforge** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Assembly Line Tracker**.
5. The day closes with a line on **Diary · Harborforge**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborforge uses it for the desk assistant: draft a reply, summarize **Diary · Harborforge**, or turn a manufacturing note into a customer message in the language of Portugal.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Harborforge uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `HARB-0202`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Assembly Line Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Assembly Line Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborforge in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

