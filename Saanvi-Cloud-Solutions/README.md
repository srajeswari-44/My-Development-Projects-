# Saanvi Cloud Solutions – Corporate Website & CMS

Enterprise corporate website for **Saanvi Cloud Solutions (SCS)** with a secure, role-based CMS.
Every service, solution, project, job, industry, statistic, blog post, team member, SEO entry and
company detail is managed in the CMS and rendered server-side — changes are live instantly, with no
client-side loading states or spinners.

**Stack:** Core PHP 8.2+ (MVC-style, no framework) · MySQL 8 / MariaDB 10.4+ (PDO) · Apache + mod_rewrite ·
Bootstrap 5 · Vanilla JS · Bootstrap Icons · self-hosted fonts. No Node.js build step, no React/Laravel/WordPress.

---

## Quick start (XAMPP, Windows/macOS/Linux)

1. Copy the `saanvi-cloud-solutions` folder into `C:\xampp\htdocs\` (macOS: `/Applications/XAMPP/htdocs/`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **http://localhost/phpmyadmin** → *Import* → choose `database/database.sql` → *Go*.
   (This creates the `saanvi_cloud_solutions` database with all tables and seed content.)
4. Copy `.env.example` to `.env` (defaults already match XAMPP: user `root`, empty password).
5. Visit:
   - Website: **http://localhost/saanvi-cloud-solutions/**
   - CMS: **http://localhost/saanvi-cloud-solutions/admin**

**First CMS login:** `admin@saanvicloud.local` / `ChangeMe@123` — you are forced to set a new
password immediately. Then create named user accounts and change the admin email under *CMS Users*.

Full instructions: [`docs/INSTALLATION.md`](docs/INSTALLATION.md).

---

## What's included

| Area | Pages / features |
|---|---|
| Home | Utility bar, sticky floating nav with mega menus, animated hero (orbit diagram), verified stats, Salesforce ecosystem marquee, Who We Are, Services, Technology & Solutions, Why Saanvi, Industries, Featured Projects, How We Work (sticky stacking cards), Staffing CTA, Careers CTA, Contact CTA, footer |
| Services | Listing + 6 detail pages (hero, intro, What We Deliver, benefits, process, technologies, related solutions/projects, CTA, related services) |
| Technology / Solutions | Listing + 8 landing pages (Salesforce, Agentforce, AI & Machine Intelligence, Cloud, Data, Integration, Web & Mobile, DevOps) |
| Projects | Listing with animated category filters, detail case-study pages (challenge, solution, capabilities, stack, integration, delivery model, outcome) |
| Careers | Landing, open positions (search + category filter), job detail (JobPosting schema), candidate application with secure resume upload |
| About | Overview, story, Salesforce expertise, capabilities, mission, vision, values, leadership (only when verified profiles are published) |
| Contact | Business enquiry form (AJAX + no-JS fallback), contact details, optional map |
| Insights | Blog listing and article pages |
| Legal | Privacy Policy, Terms of Use, Cookie Policy, Candidate Privacy Notice + cookie consent banner |
| CMS | Dashboard, services, solutions, projects, categories, industries, stats, jobs, applications (stage workflow, notes, secure resume download, CSV export), enquiries, blog, team, media library, SEO, company information, users & roles, activity log |
| SEO | Clean URLs, per-page titles/descriptions, canonical, Open Graph/Twitter, JSON-LD (Organization, Breadcrumb, Service, JobPosting, Article), dynamic `/sitemap.xml` and `/robots.txt` |

## Content integrity

Following the planning document, nothing unverified is presented as fact:
- Only verified statistics are shown (Founded 2021, 100+ Technology Professionals, 24/7 Business Support, 6 Service Domains).
- Sample projects, jobs and blog posts are flagged `is_demo = 1` and display a **“Sample”** badge.
  Replace or delete them before launch (the CMS dashboard reminds you).
- No client names, logos, certifications or outcome percentages are invented.
- Unknown company details (email, phone, address, legal entity, grievance officer) are
  `[bracketed placeholders]` editable under **CMS → Company Information**.

## Documentation

- [`docs/INSTALLATION.md`](docs/INSTALLATION.md) – XAMPP setup, production deployment, configuration
- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) – folder structure, request flow, how CMS data reaches the frontend
- [`docs/DATABASE.md`](docs/DATABASE.md) – schema, relationships, seed data
- [`docs/SECURITY.md`](docs/SECURITY.md) – security controls and go-live checklist

`/sitemap.xml` and `/robots.txt` are generated dynamically from published CMS content (routes in `routes/web.php`), so they never go stale.

## Configuration still required before launch

See the checklist at the end of [`docs/INSTALLATION.md`](docs/INSTALLATION.md#go-live-checklist).
