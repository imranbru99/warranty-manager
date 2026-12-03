# Beaconbarn

In Bangkok, Beaconbarn runs Warranty Manager as the daily book of the garage, from the first quote to the paid invoice.

![Dashboard of Beaconbarn](docs/screenshots/dashboard.svg)

Warranty Manager is the automotive desk Beaconbarn runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconbarn
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0778`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconbarn and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 878 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconbarn uses Warranty Manager to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0778`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconbarn only.

## Books

### Warranty Manager

Table `b0778_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Warranty Manager record 1 · Hana Kim Beaconbarn · Beaconbarn · 422.00
- Warranty Manager record 2 · Kenji Park Beaconbarn · Beaconbarn · 446.00
- Warranty Manager record 3 · Mei Kim Beaconbarn · Beaconbarn · 470.00
- Warranty Manager record 4 · Sora Park Beaconbarn · Beaconbarn · 494.00

### Accounts · Warranty Manager

Table `b0778_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Warranty Manager party 1 · Minh Kim Beaconbarn · Beaconbarn · 433.00
- Warranty Manager party 2 · Aya Park Beaconbarn · Beaconbarn · 457.00
- Warranty Manager party 3 · Wei Kim Beaconbarn · Beaconbarn · 481.00
- Warranty Manager party 4 · Haruto Park Beaconbarn · Beaconbarn · 505.00

### Money · Beaconbarn

Table `b0778_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Warranty Manager cash 1 · Linh Kim Beaconbarn · Beaconbarn · 444.00
- Warranty Manager cash 2 · Jiwoo Park Beaconbarn · Beaconbarn · 468.00
- Warranty Manager cash 3 · An Kim Beaconbarn · Beaconbarn · 492.00
- Warranty Manager cash 4 · Riku Park Beaconbarn · Beaconbarn · 516.00

### Crew · Bangkok

Table `b0778_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Warranty Manager crew 1 · Hana Kim Beaconbarn · Beaconbarn · 455.00
- Warranty Manager crew 2 · Kenji Park Beaconbarn · Beaconbarn · 479.00
- Warranty Manager crew 3 · Mei Kim Beaconbarn · Beaconbarn · 503.00
- Warranty Manager crew 4 · Sora Park Beaconbarn · Beaconbarn · 527.00

### Suppliers · Warranty Manager

Table `b0778_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Warranty Manager supply 1 · Minh Kim Beaconbarn · Beaconbarn · 466.00
- Warranty Manager supply 2 · Aya Park Beaconbarn · Beaconbarn · 490.00
- Warranty Manager supply 3 · Wei Kim Beaconbarn · Beaconbarn · 514.00
- Warranty Manager supply 4 · Haruto Park Beaconbarn · Beaconbarn · 538.00

### Diary · Beaconbarn

Table `b0778_diary`.

- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Warranty Manager diary 1 · Linh Kim Beaconbarn · Beaconbarn · 477.00
- Warranty Manager diary 2 · Jiwoo Park Beaconbarn · Beaconbarn · 501.00
- Warranty Manager diary 3 · An Kim Beaconbarn · Beaconbarn · 525.00
- Warranty Manager diary 4 · Riku Park Beaconbarn · Beaconbarn · 549.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconbarn Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Beaconbarn | manager@warranty-manager.test | password | Money, crew, and suppliers |
| Kenji Park Beaconbarn | staff@warranty-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Warranty Manager**. The first sample already there is “Warranty Manager record 1 · Hana Kim Beaconbarn · Beaconbarn”.
3. The lead checks **Money · Beaconbarn** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Warranty Manager**.
5. The day closes with a line on **Diary · Beaconbarn**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconbarn uses it for the desk assistant: draft a reply, summarize **Diary · Beaconbarn**, or turn a automotive note into a customer message in the language of Thailand.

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

Beaconbarn uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `BEAC-0778`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Warranty Manager stay readable in the local script. A post, a knowledge article, or a record title from **Warranty Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconbarn in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

