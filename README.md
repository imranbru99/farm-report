# Primepost

Open Primepost when the farm in Buenos Aires needs Farm Report handled beside payroll, vendors, and the week's cash.

![Dashboard of Primepost](docs/screenshots/dashboard.svg)

Farm Report is the agriculture desk Primepost runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primepost
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0517`
- Three roles: owner, lead, and floor
- Sample rows that name Primepost and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 617 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primepost uses Farm Report to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0517`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primepost only.

## Books

### Farm Report

Table `b0517_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Farm Report record 1 · Mateo Almeida Primepost · Primepost · 263.00
- Farm Report record 2 · Sofia Costa Primepost · Primepost · 287.00
- Farm Report record 3 · Camila Almeida Primepost · Primepost · 311.00
- Farm Report record 4 · Andre Costa Primepost · Primepost · 335.00

### Accounts · Farm Report

Table `b0517_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Farm Report party 1 · Lucia Almeida Primepost · Primepost · 274.00
- Farm Report party 2 · Diego Costa Primepost · Primepost · 298.00
- Farm Report party 3 · Valentina Almeida Primepost · Primepost · 322.00
- Farm Report party 4 · Noah Costa Primepost · Primepost · 346.00

### Money · Primepost

Table `b0517_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Farm Report cash 1 · Isabella Almeida Primepost · Primepost · 285.00
- Farm Report cash 2 · Leo Costa Primepost · Primepost · 309.00
- Farm Report cash 3 · Maya Almeida Primepost · Primepost · 333.00
- Farm Report cash 4 · Owen Costa Primepost · Primepost · 357.00

### Crew · Buenos Aires

Table `b0517_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Farm Report crew 1 · Mateo Almeida Primepost · Primepost · 296.00
- Farm Report crew 2 · Sofia Costa Primepost · Primepost · 320.00
- Farm Report crew 3 · Camila Almeida Primepost · Primepost · 344.00
- Farm Report crew 4 · Andre Costa Primepost · Primepost · 368.00

### Suppliers · Farm Report

Table `b0517_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Farm Report supply 1 · Lucia Almeida Primepost · Primepost · 307.00
- Farm Report supply 2 · Diego Costa Primepost · Primepost · 331.00
- Farm Report supply 3 · Valentina Almeida Primepost · Primepost · 355.00
- Farm Report supply 4 · Noah Costa Primepost · Primepost · 379.00

### Diary · Primepost

Table `b0517_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Farm Report diary 1 · Isabella Almeida Primepost · Primepost · 318.00
- Farm Report diary 2 · Leo Costa Primepost · Primepost · 342.00
- Farm Report diary 3 · Maya Almeida Primepost · Primepost · 366.00
- Farm Report diary 4 · Owen Costa Primepost · Primepost · 390.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primepost Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Primepost | manager@farm-report.test | password | Money, crew, and suppliers |
| Sofia Costa Primepost | staff@farm-report.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Report**. The first sample already there is “Farm Report record 1 · Mateo Almeida Primepost · Primepost”.
3. The lead checks **Money · Primepost** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Farm Report**.
5. The day closes with a line on **Diary · Primepost**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primepost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primepost uses it for the desk assistant: draft a reply, summarize **Diary · Primepost**, or turn a agriculture note into a customer message in the language of Argentina.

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

Primepost uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `PRIM-0517`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Report stay readable in the local script. A post, a knowledge article, or a record title from **Farm Report** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primepost in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

