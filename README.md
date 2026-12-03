# Lanterngate

Penang is where Lanterngate put Professional Marketing. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lanterngate](docs/screenshots/dashboard.svg)

Professional Marketing is the professional services desk Lanterngate runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanterngate
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0638`
- Three roles: owner, lead, and floor
- Sample rows that name Lanterngate and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 738 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanterngate uses Professional Marketing to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0638`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanterngate only.

## Books

### Professional Marketing

Table `b0638_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional Marketing record 1 · Hana Kim Lanterngate · Lanterngate · 2562.00
- Professional Marketing record 2 · Kenji Park Lanterngate · Lanterngate · 2586.00
- Professional Marketing record 3 · Mei Kim Lanterngate · Lanterngate · 2610.00
- Professional Marketing record 4 · Sora Park Lanterngate · Lanterngate · 2634.00

### Accounts · Professional Marketing

Table `b0638_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Marketing party 1 · Minh Kim Lanterngate · Lanterngate · 2573.00
- Professional Marketing party 2 · Aya Park Lanterngate · Lanterngate · 2597.00
- Professional Marketing party 3 · Wei Kim Lanterngate · Lanterngate · 2621.00
- Professional Marketing party 4 · Haruto Park Lanterngate · Lanterngate · 2645.00

### Money · Lanterngate

Table `b0638_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Professional Marketing cash 1 · Linh Kim Lanterngate · Lanterngate · 2584.00
- Professional Marketing cash 2 · Jiwoo Park Lanterngate · Lanterngate · 2608.00
- Professional Marketing cash 3 · An Kim Lanterngate · Lanterngate · 2632.00
- Professional Marketing cash 4 · Riku Park Lanterngate · Lanterngate · 2656.00

### Crew · Penang

Table `b0638_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Marketing crew 1 · Hana Kim Lanterngate · Lanterngate · 2595.00
- Professional Marketing crew 2 · Kenji Park Lanterngate · Lanterngate · 2619.00
- Professional Marketing crew 3 · Mei Kim Lanterngate · Lanterngate · 2643.00
- Professional Marketing crew 4 · Sora Park Lanterngate · Lanterngate · 2667.00

### Suppliers · Professional Marketing

Table `b0638_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Professional Marketing supply 1 · Minh Kim Lanterngate · Lanterngate · 2606.00
- Professional Marketing supply 2 · Aya Park Lanterngate · Lanterngate · 2630.00
- Professional Marketing supply 3 · Wei Kim Lanterngate · Lanterngate · 2654.00
- Professional Marketing supply 4 · Haruto Park Lanterngate · Lanterngate · 2678.00

### Diary · Lanterngate

Table `b0638_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Professional Marketing diary 1 · Linh Kim Lanterngate · Lanterngate · 2617.00
- Professional Marketing diary 2 · Jiwoo Park Lanterngate · Lanterngate · 2641.00
- Professional Marketing diary 3 · An Kim Lanterngate · Lanterngate · 2665.00
- Professional Marketing diary 4 · Riku Park Lanterngate · Lanterngate · 2689.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanterngate Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Lanterngate | manager@professional-marketing.test | password | Money, crew, and suppliers |
| Kenji Park Lanterngate | staff@professional-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Marketing**. The first sample already there is “Professional Marketing record 1 · Hana Kim Lanterngate · Lanterngate”.
3. The lead checks **Money · Lanterngate** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Professional Marketing**.
5. The day closes with a line on **Diary · Lanterngate**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanterngate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanterngate uses it for the desk assistant: draft a reply, summarize **Diary · Lanterngate**, or turn a professional services note into a customer message in the language of Malaysia.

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

Lanterngate uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `LANT-0638`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Professional Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanterngate in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

