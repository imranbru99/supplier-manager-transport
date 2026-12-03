# Pioneerline

Medellin is where Pioneerline put Supplier Manager Transport. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Pioneerline](docs/screenshots/dashboard.svg)

Supplier Manager Transport is the transport desk Pioneerline runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerline
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0470`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerline and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 570 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerline uses Supplier Manager Transport to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0470`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerline only.

## Books

### Supplier Manager Transport

Table `b0470_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Reference** (`reference_code`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Supplier Manager Transport record 1 · Mateo Cunha Pioneerline · Pioneerline · 4170.00
- Supplier Manager Transport record 2 · Sofia Duarte Pioneerline · Pioneerline · 4194.00
- Supplier Manager Transport record 3 · Camila Cunha Pioneerline · Pioneerline · 4218.00
- Supplier Manager Transport record 4 · Andre Duarte Pioneerline · Pioneerline · 4242.00

### Accounts · Supplier Manager Transport

Table `b0470_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Supplier Manager Transport party 1 · Lucia Cunha Pioneerline · Pioneerline · 4181.00
- Supplier Manager Transport party 2 · Diego Duarte Pioneerline · Pioneerline · 4205.00
- Supplier Manager Transport party 3 · Valentina Cunha Pioneerline · Pioneerline · 4229.00
- Supplier Manager Transport party 4 · Noah Duarte Pioneerline · Pioneerline · 4253.00

### Money · Pioneerline

Table `b0470_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Supplier Manager Transport cash 1 · Isabella Cunha Pioneerline · Pioneerline · 4192.00
- Supplier Manager Transport cash 2 · Leo Duarte Pioneerline · Pioneerline · 4216.00
- Supplier Manager Transport cash 3 · Maya Cunha Pioneerline · Pioneerline · 4240.00
- Supplier Manager Transport cash 4 · Owen Duarte Pioneerline · Pioneerline · 4264.00

### Crew · Medellin

Table `b0470_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Supplier Manager Transport crew 1 · Mateo Cunha Pioneerline · Pioneerline · 4203.00
- Supplier Manager Transport crew 2 · Sofia Duarte Pioneerline · Pioneerline · 4227.00
- Supplier Manager Transport crew 3 · Camila Cunha Pioneerline · Pioneerline · 4251.00
- Supplier Manager Transport crew 4 · Andre Duarte Pioneerline · Pioneerline · 4275.00

### Suppliers · Supplier Manager Transport

Table `b0470_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Supplier Manager Transport supply 1 · Lucia Cunha Pioneerline · Pioneerline · 4214.00
- Supplier Manager Transport supply 2 · Diego Duarte Pioneerline · Pioneerline · 4238.00
- Supplier Manager Transport supply 3 · Valentina Cunha Pioneerline · Pioneerline · 4262.00
- Supplier Manager Transport supply 4 · Noah Duarte Pioneerline · Pioneerline · 4286.00

### Diary · Pioneerline

Table `b0470_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Supplier Manager Transport diary 1 · Isabella Cunha Pioneerline · Pioneerline · 4225.00
- Supplier Manager Transport diary 2 · Leo Duarte Pioneerline · Pioneerline · 4249.00
- Supplier Manager Transport diary 3 · Maya Cunha Pioneerline · Pioneerline · 4273.00
- Supplier Manager Transport diary 4 · Owen Duarte Pioneerline · Pioneerline · 4297.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerline Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Pioneerline | manager@supplier-manager-transport.test | password | Money, crew, and suppliers |
| Sofia Duarte Pioneerline | staff@supplier-manager-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Transport**. The first sample already there is “Supplier Manager Transport record 1 · Mateo Cunha Pioneerline · Pioneerline”.
3. The lead checks **Money · Pioneerline** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Supplier Manager Transport**.
5. The day closes with a line on **Diary · Pioneerline**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerline uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerline**, or turn a transport note into a customer message in the language of Colombia.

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

Pioneerline uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `PION-0470`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Transport stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerline in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

