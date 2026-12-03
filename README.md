# Keelloft

Auto CRM is the operating desk Keelloft uses in Dhaka for automotive work: customers, stock, money, and the people on the garage.

![Dashboard of Keelloft](docs/screenshots/dashboard.svg)

Auto CRM is the automotive desk Keelloft runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keelloft
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0737`
- Three roles: owner, lead, and floor
- Sample rows that name Keelloft and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 837 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keelloft uses Auto CRM to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0737`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keelloft only.

## Books

### Auto CRM

Table `b0737_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Auto CRM record 1 · Amina Sultana Keelloft · Keelloft · 4443.00
- Auto CRM record 2 · Yusuf Hossain Keelloft · Keelloft · 4467.00
- Auto CRM record 3 · Noor Sultana Keelloft · Keelloft · 4491.00
- Auto CRM record 4 · Farid Hossain Keelloft · Keelloft · 4515.00

### Accounts · Auto CRM

Table `b0737_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Auto CRM party 1 · Hana Sultana Keelloft · Keelloft · 4454.00
- Auto CRM party 2 · Imran Hossain Keelloft · Keelloft · 4478.00
- Auto CRM party 3 · Sadia Sultana Keelloft · Keelloft · 4502.00
- Auto CRM party 4 · Rahim Hossain Keelloft · Keelloft · 4526.00

### Money · Keelloft

Table `b0737_cash`.

- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Auto CRM cash 1 · Lamia Sultana Keelloft · Keelloft · 4465.00
- Auto CRM cash 2 · Kabir Hossain Keelloft · Keelloft · 4489.00
- Auto CRM cash 3 · Nusrat Sultana Keelloft · Keelloft · 4513.00
- Auto CRM cash 4 · Tariq Hossain Keelloft · Keelloft · 4537.00

### Crew · Dhaka

Table `b0737_crew`.

- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Auto CRM crew 1 · Amina Sultana Keelloft · Keelloft · 4476.00
- Auto CRM crew 2 · Yusuf Hossain Keelloft · Keelloft · 4500.00
- Auto CRM crew 3 · Noor Sultana Keelloft · Keelloft · 4524.00
- Auto CRM crew 4 · Farid Hossain Keelloft · Keelloft · 4548.00

### Suppliers · Auto CRM

Table `b0737_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Auto CRM supply 1 · Hana Sultana Keelloft · Keelloft · 4487.00
- Auto CRM supply 2 · Imran Hossain Keelloft · Keelloft · 4511.00
- Auto CRM supply 3 · Sadia Sultana Keelloft · Keelloft · 4535.00
- Auto CRM supply 4 · Rahim Hossain Keelloft · Keelloft · 4559.00

### Diary · Keelloft

Table `b0737_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Auto CRM diary 1 · Lamia Sultana Keelloft · Keelloft · 4498.00
- Auto CRM diary 2 · Kabir Hossain Keelloft · Keelloft · 4522.00
- Auto CRM diary 3 · Nusrat Sultana Keelloft · Keelloft · 4546.00
- Auto CRM diary 4 · Tariq Hossain Keelloft · Keelloft · 4570.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keelloft Owner | admin@example.com | password | Every book, settings, and users |
| Amina Sultana Keelloft | manager@auto-crm.test | password | Money, crew, and suppliers |
| Yusuf Hossain Keelloft | staff@auto-crm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Auto CRM**. The first sample already there is “Auto CRM record 1 · Amina Sultana Keelloft · Keelloft”.
3. The lead checks **Money · Keelloft** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Auto CRM**.
5. The day closes with a line on **Diary · Keelloft**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keelloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keelloft uses it for the desk assistant: draft a reply, summarize **Diary · Keelloft**, or turn a automotive note into a customer message in the language of Bangladesh.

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

Keelloft uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `KEEL-0737`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Auto CRM stay readable in the local script. A post, a knowledge article, or a record title from **Auto CRM** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keelloft in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

