# Crownandco

Telemedicine Basic is the operating desk Crownandco uses in Toronto for healthcare work: customers, stock, money, and the people on the clinic.

![Dashboard of Crownandco](docs/screenshots/dashboard.svg)

Telemedicine Basic is the healthcare desk Crownandco runs in Toronto, Canada. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CAD. Tax is seeded as HST at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownandco
- Admin at `/admin` with a dashboard that counts every book in CAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0329`
- Three roles: owner, lead, and floor
- Sample rows that name Crownandco and are not the rows of another app
- Chat on the public site
- Canada profile: CAD, HST 13%, timezone America/Toronto, locale en_CA, address 429 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownandco uses Telemedicine Basic to keep the day's work in Toronto: the main record, the people who pay, the money in CAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, HST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0329`

This copy is seeded for Canada (CAD, HST 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownandco only.

## Books

### Telemedicine Basic

Table `b0329_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Telemedicine Basic record 1 · Mateo Oliveira Crownandco · Crownandco · 1491.00
- Telemedicine Basic record 2 · Sofia Santos Crownandco · Crownandco · 1515.00
- Telemedicine Basic record 3 · Camila Oliveira Crownandco · Crownandco · 1539.00
- Telemedicine Basic record 4 · Andre Santos Crownandco · Crownandco · 1563.00

### Accounts · Telemedicine Basic

Table `b0329_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Telemedicine Basic party 1 · Lucia Oliveira Crownandco · Crownandco · 1502.00
- Telemedicine Basic party 2 · Diego Santos Crownandco · Crownandco · 1526.00
- Telemedicine Basic party 3 · Valentina Oliveira Crownandco · Crownandco · 1550.00
- Telemedicine Basic party 4 · Noah Santos Crownandco · Crownandco · 1574.00

### Money · Crownandco

Table `b0329_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Telemedicine Basic cash 1 · Isabella Oliveira Crownandco · Crownandco · 1513.00
- Telemedicine Basic cash 2 · Leo Santos Crownandco · Crownandco · 1537.00
- Telemedicine Basic cash 3 · Maya Oliveira Crownandco · Crownandco · 1561.00
- Telemedicine Basic cash 4 · Owen Santos Crownandco · Crownandco · 1585.00

### Crew · Toronto

Table `b0329_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Telemedicine Basic crew 1 · Mateo Oliveira Crownandco · Crownandco · 1524.00
- Telemedicine Basic crew 2 · Sofia Santos Crownandco · Crownandco · 1548.00
- Telemedicine Basic crew 3 · Camila Oliveira Crownandco · Crownandco · 1572.00
- Telemedicine Basic crew 4 · Andre Santos Crownandco · Crownandco · 1596.00

### Suppliers · Telemedicine Basic

Table `b0329_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Telemedicine Basic supply 1 · Lucia Oliveira Crownandco · Crownandco · 1535.00
- Telemedicine Basic supply 2 · Diego Santos Crownandco · Crownandco · 1559.00
- Telemedicine Basic supply 3 · Valentina Oliveira Crownandco · Crownandco · 1583.00
- Telemedicine Basic supply 4 · Noah Santos Crownandco · Crownandco · 1607.00

### Diary · Crownandco

Table `b0329_diary`.

- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Telemedicine Basic diary 1 · Isabella Oliveira Crownandco · Crownandco · 1546.00
- Telemedicine Basic diary 2 · Leo Santos Crownandco · Crownandco · 1570.00
- Telemedicine Basic diary 3 · Maya Oliveira Crownandco · Crownandco · 1594.00
- Telemedicine Basic diary 4 · Owen Santos Crownandco · Crownandco · 1618.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Oliveira Crownandco | manager@telemedicine-basic.test | password | Money, crew, and suppliers |
| Sofia Santos Crownandco | staff@telemedicine-basic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Telemedicine Basic**. The first sample already there is “Telemedicine Basic record 1 · Mateo Oliveira Crownandco · Crownandco”.
3. The lead checks **Money · Crownandco** and marks what was paid.
4. Crew changes go on **Crew · Toronto**. Supplier changes go on **Suppliers · Telemedicine Basic**.
5. The day closes with a line on **Diary · Crownandco**.
6. Settings is where the owner changes the logo, the Canada tax, or the CAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownandco uses it for the desk assistant: draft a reply, summarize **Diary · Crownandco**, or turn a healthcare note into a customer message in the language of Canada.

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

Crownandco uses it when a CAD document has to print in the script Toronto actually uses. An invoice prefix `CROW-0329`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Telemedicine Basic stay readable in the local script. A post, a knowledge article, or a record title from **Telemedicine Basic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownandco in Toronto
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in CAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Canada and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

