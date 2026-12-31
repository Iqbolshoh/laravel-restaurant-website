# 🍽️ Laravel Restaurant Website — Restoran

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-PHPUnit-3C9CD7?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

A four-page restaurant website built with **Laravel 13, Blade and Tailwind CSS 4**: a full-screen photo hero, a priced menu, a team page and a contact page with a validated form and a map. The cream-and-gold design works from a 390 px phone up to a wide desktop. The interface is in **Uzbek**, written in the new Latin alphabet (ö, ğ, ş, ç), with prices in söm.

> ℹ️ This is a front-end / Blade project. The dishes, prices, team and address are written directly in the Blade views. There is no database model or admin panel, and the contact form checks its fields in the browser and shows a confirmation without sending anything to a server.

![Home page](./screenshots/home-hero.png)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🏠 **Home page**: full-screen photo hero with two call-to-action buttons, a three-card "Why us" section with a hover lift, and four favourite dishes.
- 📋 **Menu**: Uzbek national dishes and European dishes side by side with descriptions and prices, plus a drinks grid (14 items).
- 👨‍🍳 **Team**: four staff cards with a round photo, role and short bio.
- 📬 **Contact form**: labelled name, phone and message fields with inline error messages, focus on the first wrong field and a green confirmation banner.
- 📍 **Contact details**: address, clickable phone numbers and email, opening hours, an embedded Google Map and social icons.
- 🧭 **Sticky header**: translucent blurred navbar; the current page is highlighted in the desktop nav, the mobile menu and the footer.
- 📱 **Responsive**: burger menu with `aria-expanded` on phones, grids from one column up to four on desktop.
- 🚫 **Custom 404 page** in the same style, with a link back home.
- 🎨 **Design tokens**: `gold`, `dark`, `cream` and `softgray` colours plus Inter and Playfair Display fonts, defined once in Tailwind's `@theme`.
- 🧪 **Feature tests** for every page title, the contact form markup and the 404 page.

## 📸 Screenshots

### 🖥 Desktop

| Home | Menu |
| :---: | :---: |
| ![Home](./screenshots/home.png) | ![Menu](./screenshots/menu.png) |
| **Team** | **Contact** |
| ![Team](./screenshots/team.png) | ![Contact](./screenshots/contact.png) |
| **Hero** | **"Why us" cards (hover)** |
| ![Hero](./screenshots/home-hero.png) | ![Why us hover](./screenshots/home-why-us-hover.png) |
| **Contact form: errors** | **Contact form: sent** |
| ![Contact form errors](./screenshots/contact-form-errors.png) | ![Contact form success](./screenshots/contact-form-success.png) |
| **404 page** | |
| ![404](./screenshots/404.png) | |

### 📟 Tablet

| Home | Menu |
| :---: | :---: |
| <img src="./screenshots/tablet-home.png" alt="Tablet home" width="360"> | <img src="./screenshots/tablet-menu.png" alt="Tablet menu" width="360"> |

### 📱 Mobile

| Home | Navigation | Menu | Team |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.png" alt="Mobile home" width="190"> | <img src="./screenshots/mobile-navigation.png" alt="Mobile navigation" width="190"> | <img src="./screenshots/mobile-menu.png" alt="Mobile menu page" width="190"> | <img src="./screenshots/mobile-team.png" alt="Mobile team" width="190"> |
| **Contact** | **Form errors** | **404** | |
| <img src="./screenshots/mobile-contact.png" alt="Mobile contact" width="190"> | <img src="./screenshots/mobile-contact-errors.png" alt="Mobile form errors" width="190"> | <img src="./screenshots/mobile-404.png" alt="Mobile 404" width="190"> | |

## 🧭 How to Use

| URL | Page |
| --- | --- |
| `/` | 🏠 Home |
| `/menu` | 📋 Menu with prices |
| `/team` | 👨‍🍳 Our team |
| `/contact` | 📬 Contact form, details and map (the "book a table" button in the header also leads here) |
| anything else | 🚫 Custom 404 page |

To change the content, edit the Blade views:

- 🍲 dishes and prices → `resources/views/menu.blade.php`
- 🏠 hero, "why us" cards, favourite dishes → `resources/views/home.blade.php`
- 👨‍🍳 staff → `resources/views/team.blade.php`
- 📍 form, address, phones, map, social links → `resources/views/contact.blade.php`
- 🧭 restaurant name, navigation, footer → `resources/views/layouts/app.blade.php`
- 🎨 colours and fonts → the `@theme` block in `resources/css/app.css`

## 🚀 Getting Started

### ✅ Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-restaurant-website.git
cd laravel-restaurant-website
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

The pages do not read the database, but Laravel keeps sessions and cache in it by default. The quickest setup is SQLite:

```bash
# in .env: DB_CONNECTION=sqlite (and comment out the other DB_* lines)
touch database/database.sqlite
php artisan migrate
```

MySQL works too: create a database and put its name and credentials in `.env`.

### 3️⃣ Run it

```bash
php artisan serve
# or the full dev stack: server + queue + logs + Vite with hot reload
composer run dev
```

Open <http://127.0.0.1:8000>.

> 💡 The layout loads the Vite bundle only when `public/build/manifest.json` (after `npm run build`) or `public/hot` (while `npm run dev` runs) exists. Without either, the pages render unstyled.

### 🧪 Tests

```bash
php artisan test
```

## 🗂 Structure

```
laravel-restaurant-website/
├── resources/
│   ├── css/app.css                 # Tailwind CSS 4 entry, @theme colours and fonts
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php   # Sticky header, mobile menu, footer
│       ├── home.blade.php          # Hero, "why us", favourite dishes
│       ├── menu.blade.php          # Uzbek and European dishes, drinks
│       ├── team.blade.php          # Staff cards
│       ├── contact.blade.php       # Validated form, contact details, Google Map
│       └── errors/404.blade.php    # Custom 404 page
├── routes/web.php                  # /, /menu, /team, /contact
├── tests/Feature/ExampleTest.php   # Page, form and 404 tests
├── screenshots/                    # Images used in this README
└── vite.config.js
```

## 🛠 Tech Stack

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

- ⚙️ **Backend**: Laravel 13 routes returning Blade views
- 🎨 **Styling**: Tailwind CSS 4 through `@tailwindcss/vite`, Google Fonts (Inter, Playfair Display), Font Awesome icons
- 🖼 **Photos**: [Unsplash](https://unsplash.com)
- 🧪 **Tests**: PHPUnit 12

## 🤝 Contributing

Contributions are welcome! Good next steps:

- 🗃 move dishes and categories into `Dish` / `Category` models with migrations and seeders, and render the menu with `@foreach`;
- 📨 send the contact form to a controller that also validates it on the server and stores messages or table bookings;
- 🔐 add a small admin panel to edit the menu and the team;
- 🌍 add Russian and English translations with Laravel's localisation;
- 🖼 pick home page photos that match the dish names.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![Phone](https://img.shields.io/badge/Phone-+998_99_779_93_33-0F9D58?style=for-the-badge&logo=phone&logoColor=white)](tel:+998997799333)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
