# Northworks

Northworks keeps Mobile POS on one screen so a retail team in Colombo can see jobs, stock, and cash together.

![Dashboard of Northworks](docs/screenshots/dashboard.svg)

Mobile POS is the retail desk Northworks runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northworks
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0051`
- Three roles: owner, lead, and floor
- Sample rows that name Northworks and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 151 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northworks uses Mobile POS to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0051`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northworks only.

## Books

### Mobile POS

Table `b0051_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Taxable** (`taxable_item`, bool)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Mobile POS record 1 · Amina Rahman Northworks · Northworks · 1009.00
- Mobile POS record 2 · Yusuf Khan Northworks · Northworks · 1033.00
- Mobile POS record 3 · Noor Rahman Northworks · Northworks · 1057.00
- Mobile POS record 4 · Farid Khan Northworks · Northworks · 1081.00

### Accounts · Mobile POS

Table `b0051_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Opted in** (`opted_in`, bool)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Mobile POS party 1 · Hana Rahman Northworks · Northworks · 1020.00
- Mobile POS party 2 · Imran Khan Northworks · Northworks · 1044.00
- Mobile POS party 3 · Sadia Rahman Northworks · Northworks · 1068.00
- Mobile POS party 4 · Rahim Khan Northworks · Northworks · 1092.00

### Money · Northworks

Table `b0051_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Mobile POS cash 1 · Lamia Rahman Northworks · Northworks · 1031.00
- Mobile POS cash 2 · Kabir Khan Northworks · Northworks · 1055.00
- Mobile POS cash 3 · Nusrat Rahman Northworks · Northworks · 1079.00
- Mobile POS cash 4 · Tariq Khan Northworks · Northworks · 1103.00

### Crew · Colombo

Table `b0051_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Mobile POS crew 1 · Amina Rahman Northworks · Northworks · 1042.00
- Mobile POS crew 2 · Yusuf Khan Northworks · Northworks · 1066.00
- Mobile POS crew 3 · Noor Rahman Northworks · Northworks · 1090.00
- Mobile POS crew 4 · Farid Khan Northworks · Northworks · 1114.00

### Suppliers · Mobile POS

Table `b0051_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Mobile POS supply 1 · Hana Rahman Northworks · Northworks · 1053.00
- Mobile POS supply 2 · Imran Khan Northworks · Northworks · 1077.00
- Mobile POS supply 3 · Sadia Rahman Northworks · Northworks · 1101.00
- Mobile POS supply 4 · Rahim Khan Northworks · Northworks · 1125.00

### Diary · Northworks

Table `b0051_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Mobile POS diary 1 · Lamia Rahman Northworks · Northworks · 1064.00
- Mobile POS diary 2 · Kabir Khan Northworks · Northworks · 1088.00
- Mobile POS diary 3 · Nusrat Rahman Northworks · Northworks · 1112.00
- Mobile POS diary 4 · Tariq Khan Northworks · Northworks · 1136.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northworks Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Northworks | manager@mobile-pos.test | password | Money, crew, and suppliers |
| Yusuf Khan Northworks | staff@mobile-pos.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Mobile POS**. The first sample already there is “Mobile POS record 1 · Amina Rahman Northworks · Northworks”.
3. The lead checks **Money · Northworks** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Mobile POS**.
5. The day closes with a line on **Diary · Northworks**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northworks uses it for the desk assistant: draft a reply, summarize **Diary · Northworks**, or turn a retail note into a customer message in the language of Sri Lanka.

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

Northworks uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `NORT-0051`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Mobile POS stay readable in the local script. A post, a knowledge article, or a record title from **Mobile POS** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northworks in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

