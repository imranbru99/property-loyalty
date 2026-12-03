# Umbertable

Umbertable's Property Loyalty is the real estate record: a customer, a job, a price, and the person who did the work.

![Dashboard of Umbertable](docs/screenshots/dashboard.svg)

Property Loyalty is the real estate desk Umbertable runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umbertable
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0447`
- Three roles: owner, lead, and floor
- Sample rows that name Umbertable and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 547 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umbertable uses Property Loyalty to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0447`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umbertable only.

## Books

### Property Loyalty

Table `b0447_record`.

- **Member code** (`member_code`, string)
- **Points** (`points_balance`, int)
- **Tier** (`tier_name`, select)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Property Loyalty record 1 · Amara Nkrumah Umbertable · Umbertable · 3733.00
- Property Loyalty record 2 · Chika Mensah Umbertable · Umbertable · 3757.00
- Property Loyalty record 3 · Kwame Nkrumah Umbertable · Umbertable · 3781.00
- Property Loyalty record 4 · Amina Mensah Umbertable · Umbertable · 3805.00

### Accounts · Property Loyalty

Table `b0447_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Property Loyalty party 1 · Jelani Nkrumah Umbertable · Umbertable · 3744.00
- Property Loyalty party 2 · Zuri Mensah Umbertable · Umbertable · 3768.00
- Property Loyalty party 3 · Kofi Nkrumah Umbertable · Umbertable · 3792.00
- Property Loyalty party 4 · Ayo Mensah Umbertable · Umbertable · 3816.00

### Money · Umbertable

Table `b0447_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Property Loyalty cash 1 · Imani Nkrumah Umbertable · Umbertable · 3755.00
- Property Loyalty cash 2 · Thabo Mensah Umbertable · Umbertable · 3779.00
- Property Loyalty cash 3 · Nia Nkrumah Umbertable · Umbertable · 3803.00
- Property Loyalty cash 4 · Sefu Mensah Umbertable · Umbertable · 3827.00

### Crew · Johannesburg

Table `b0447_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Property Loyalty crew 1 · Amara Nkrumah Umbertable · Umbertable · 3766.00
- Property Loyalty crew 2 · Chika Mensah Umbertable · Umbertable · 3790.00
- Property Loyalty crew 3 · Kwame Nkrumah Umbertable · Umbertable · 3814.00
- Property Loyalty crew 4 · Amina Mensah Umbertable · Umbertable · 3838.00

### Suppliers · Property Loyalty

Table `b0447_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Property Loyalty supply 1 · Jelani Nkrumah Umbertable · Umbertable · 3777.00
- Property Loyalty supply 2 · Zuri Mensah Umbertable · Umbertable · 3801.00
- Property Loyalty supply 3 · Kofi Nkrumah Umbertable · Umbertable · 3825.00
- Property Loyalty supply 4 · Ayo Mensah Umbertable · Umbertable · 3849.00

### Diary · Umbertable

Table `b0447_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Property Loyalty diary 1 · Imani Nkrumah Umbertable · Umbertable · 3788.00
- Property Loyalty diary 2 · Thabo Mensah Umbertable · Umbertable · 3812.00
- Property Loyalty diary 3 · Nia Nkrumah Umbertable · Umbertable · 3836.00
- Property Loyalty diary 4 · Sefu Mensah Umbertable · Umbertable · 3860.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umbertable Owner | admin@example.com | password | Every book, settings, and users |
| Amara Nkrumah Umbertable | manager@property-loyalty.test | password | Money, crew, and suppliers |
| Chika Mensah Umbertable | staff@property-loyalty.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Property Loyalty**. The first sample already there is “Property Loyalty record 1 · Amara Nkrumah Umbertable · Umbertable”.
3. The lead checks **Money · Umbertable** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Property Loyalty**.
5. The day closes with a line on **Diary · Umbertable**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umbertable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umbertable uses it for the desk assistant: draft a reply, summarize **Diary · Umbertable**, or turn a real estate note into a customer message in the language of South Africa.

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

Umbertable uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `UMBE-0447`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Property Loyalty stay readable in the local script. A post, a knowledge article, or a record title from **Property Loyalty** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umbertable in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

