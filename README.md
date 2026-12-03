# Timberline

Timberline in Busan: For transport in Busan, Timberline uses Transport Loyalty instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Timberline](docs/screenshots/dashboard.svg)

Transport Loyalty is the transport desk Timberline runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Timberline
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `TIMB-0496`
- Three roles: owner, lead, and floor
- Sample rows that name Timberline and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 596 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Timberline uses Transport Loyalty to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `TIMB-0496`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Timberline only.

## Books

### Transport Loyalty

Table `b0496_record`.

- **Member code** (`member_code`, string)
- **Points** (`points_balance`, int)
- **Joined** (`joined_on`, date)
- **Trip cost** (`trip_cost`, decimal)
- **Delivered** (`delivered`, bool)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Transport Loyalty record 1 · Hana Suzuki Timberline · Timberline · 4664.00
- Transport Loyalty record 2 · Kenji Sato Timberline · Timberline · 4688.00
- Transport Loyalty record 3 · Mei Suzuki Timberline · Timberline · 4712.00
- Transport Loyalty record 4 · Sora Sato Timberline · Timberline · 4736.00

### Accounts · Transport Loyalty

Table `b0496_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Transport Loyalty party 1 · Minh Suzuki Timberline · Timberline · 4675.00
- Transport Loyalty party 2 · Aya Sato Timberline · Timberline · 4699.00
- Transport Loyalty party 3 · Wei Suzuki Timberline · Timberline · 4723.00
- Transport Loyalty party 4 · Haruto Sato Timberline · Timberline · 4747.00

### Money · Timberline

Table `b0496_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Transport Loyalty cash 1 · Linh Suzuki Timberline · Timberline · 4686.00
- Transport Loyalty cash 2 · Jiwoo Sato Timberline · Timberline · 4710.00
- Transport Loyalty cash 3 · An Suzuki Timberline · Timberline · 4734.00
- Transport Loyalty cash 4 · Riku Sato Timberline · Timberline · 4758.00

### Crew · Busan

Table `b0496_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Transport Loyalty crew 1 · Hana Suzuki Timberline · Timberline · 4697.00
- Transport Loyalty crew 2 · Kenji Sato Timberline · Timberline · 4721.00
- Transport Loyalty crew 3 · Mei Suzuki Timberline · Timberline · 4745.00
- Transport Loyalty crew 4 · Sora Sato Timberline · Timberline · 4769.00

### Suppliers · Transport Loyalty

Table `b0496_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Transport Loyalty supply 1 · Minh Suzuki Timberline · Timberline · 4708.00
- Transport Loyalty supply 2 · Aya Sato Timberline · Timberline · 4732.00
- Transport Loyalty supply 3 · Wei Suzuki Timberline · Timberline · 4756.00
- Transport Loyalty supply 4 · Haruto Sato Timberline · Timberline · 4780.00

### Diary · Timberline

Table `b0496_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Transport Loyalty diary 1 · Linh Suzuki Timberline · Timberline · 4719.00
- Transport Loyalty diary 2 · Jiwoo Sato Timberline · Timberline · 4743.00
- Transport Loyalty diary 3 · An Suzuki Timberline · Timberline · 4767.00
- Transport Loyalty diary 4 · Riku Sato Timberline · Timberline · 4791.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Timberline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Timberline | manager@transport-loyalty.test | password | Money, crew, and suppliers |
| Kenji Sato Timberline | staff@transport-loyalty.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Loyalty**. The first sample already there is “Transport Loyalty record 1 · Hana Suzuki Timberline · Timberline”.
3. The lead checks **Money · Timberline** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Transport Loyalty**.
5. The day closes with a line on **Diary · Timberline**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Timberline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Timberline uses it for the desk assistant: draft a reply, summarize **Diary · Timberline**, or turn a transport note into a customer message in the language of South Korea.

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

Timberline uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `TIMB-0496`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Loyalty stay readable in the local script. A post, a knowledge article, or a record title from **Transport Loyalty** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Timberline in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

