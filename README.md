<div align="center">

# Brezzo — Tech Company Website

**Bilingual (English / Arabic) website for Brezzo, a technology company offering software development, AI automation, web solutions and digital marketing.**

[![Live site](https://img.shields.io/badge/live-brezzo.co-014fb6?style=flat-square)](https://www.brezzo.co)
![PHP](https://img.shields.io/badge/PHP-8-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-88CE02?style=flat-square&logo=greensock&logoColor=black)
![Three.js](https://img.shields.io/badge/Three.js-000000?style=flat-square&logo=threedotjs&logoColor=white)

</div>

---

## Overview

The Brezzo website presents the company's services, portfolio, packages and blog, with 3D and motion effects and a full **English / Arabic (RTL)** experience. It runs on a lightweight custom **MVC framework** written in PHP, with an admin panel to manage all content.

## Features

**Public website**
- Home, About, Portfolio (with detail pages), Packages, Blog and Contact
- English ⇄ Arabic switch with full RTL layout
- 3D and scroll animations (Three.js, GSAP)
- Desktop side navigation and mobile bottom navigation
- Contact form with CSRF protection and AJAX submission
- Privacy policy and terms pages

**Admin panel** (`/admin`)
- Secure login and dashboard
- Portfolio, blog, partners and packages management
- Show / hide partners and packages, mark “popular” packages

**Architecture**
- Custom MVC: router, controllers, models, views
- Singleton PDO database layer with prepared statements
- Language files for each locale (`app/Lang/en.php`, `ar.php`)

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8, custom MVC framework |
| Database | MySQL |
| Frontend | Vanilla JavaScript, GSAP, Three.js |
| Styling | Custom CSS (Grid, Flexbox), Inter + Noto Sans Arabic |

## Getting started

```bash
git clone https://github.com/BreenAhmed/brezzo-tech-company-website.git
cd brezzo-tech-company-website
```

1. Create a database and import the structure:
   ```bash
   mysql -u USER -p DATABASE < database/schema.sql
   ```
2. Create your configuration (it is git-ignored):
   ```bash
   cp config/config.example.php config/config.php
   ```
   Set `BASE_URL`, database credentials and contact emails.
3. Serve with Apache + PHP (`.htaccess` routes all requests to `index.php`).

## Project structure

```
├── app/
│   ├── Controllers/   Page, blog, portfolio, packages, admin controllers
│   ├── Core/          Router, Controller, Model, View, Database
│   ├── Lang/          en.php · ar.php
│   ├── Models/
│   └── Views/
├── config/            config.example.php
├── database/          schema.sql
└── index.php          Front controller and routes
```

---

<div align="center">
Built by <a href="https://github.com/BreenAhmed">Breen</a> · <a href="https://www.brezzo.co">Brezzo</a>
</div>
