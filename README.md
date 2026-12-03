# Copperroom

Open Copperroom when the campus in Osaka needs Student Feedback handled beside payroll, vendors, and the week's cash.

![Dashboard of Copperroom](docs/screenshots/dashboard.svg)

Student Feedback is the education desk Copperroom runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperroom
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0357`
- Three roles: owner, lead, and floor
- Sample rows that name Copperroom and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 457 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperroom uses Student Feedback to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0357`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperroom only.

## Books

### Student Feedback

Table `b0357_record`.

- **Student code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Enrolled** (`enrolled_on`, date)
- **Session date** (`session_on`, date)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Student Feedback record 1 · Hana Tran Copperroom · Copperroom · 2023.00
- Student Feedback record 2 · Kenji Nguyen Copperroom · Copperroom · 2047.00
- Student Feedback record 3 · Mei Tran Copperroom · Copperroom · 2071.00
- Student Feedback record 4 · Sora Nguyen Copperroom · Copperroom · 2095.00

### Accounts · Student Feedback

Table `b0357_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Reference** (`reference_code`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Student Feedback party 1 · Minh Tran Copperroom · Copperroom · 2034.00
- Student Feedback party 2 · Aya Nguyen Copperroom · Copperroom · 2058.00
- Student Feedback party 3 · Wei Tran Copperroom · Copperroom · 2082.00
- Student Feedback party 4 · Haruto Nguyen Copperroom · Copperroom · 2106.00

### Money · Copperroom

Table `b0357_cash`.

- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Student Feedback cash 1 · Linh Tran Copperroom · Copperroom · 2045.00
- Student Feedback cash 2 · Jiwoo Nguyen Copperroom · Copperroom · 2069.00
- Student Feedback cash 3 · An Tran Copperroom · Copperroom · 2093.00
- Student Feedback cash 4 · Riku Nguyen Copperroom · Copperroom · 2117.00

### Crew · Osaka

Table `b0357_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Student Feedback crew 1 · Hana Tran Copperroom · Copperroom · 2056.00
- Student Feedback crew 2 · Kenji Nguyen Copperroom · Copperroom · 2080.00
- Student Feedback crew 3 · Mei Tran Copperroom · Copperroom · 2104.00
- Student Feedback crew 4 · Sora Nguyen Copperroom · Copperroom · 2128.00

### Suppliers · Student Feedback

Table `b0357_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)

Sample rows already loaded:

- Student Feedback supply 1 · Minh Tran Copperroom · Copperroom · 2067.00
- Student Feedback supply 2 · Aya Nguyen Copperroom · Copperroom · 2091.00
- Student Feedback supply 3 · Wei Tran Copperroom · Copperroom · 2115.00
- Student Feedback supply 4 · Haruto Nguyen Copperroom · Copperroom · 2139.00

### Diary · Copperroom

Table `b0357_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Student Feedback diary 1 · Linh Tran Copperroom · Copperroom · 2078.00
- Student Feedback diary 2 · Jiwoo Nguyen Copperroom · Copperroom · 2102.00
- Student Feedback diary 3 · An Tran Copperroom · Copperroom · 2126.00
- Student Feedback diary 4 · Riku Nguyen Copperroom · Copperroom · 2150.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Copperroom | manager@student-feedback.test | password | Money, crew, and suppliers |
| Kenji Nguyen Copperroom | staff@student-feedback.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Student Feedback**. The first sample already there is “Student Feedback record 1 · Hana Tran Copperroom · Copperroom”.
3. The lead checks **Money · Copperroom** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Student Feedback**.
5. The day closes with a line on **Diary · Copperroom**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperroom uses it for the desk assistant: draft a reply, summarize **Diary · Copperroom**, or turn a education note into a customer message in the language of Japan.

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

Copperroom uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `COPP-0357`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Student Feedback stay readable in the local script. A post, a knowledge article, or a record title from **Student Feedback** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperroom in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

