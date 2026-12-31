# 🍽️ Restoran Website — Laravel Restaurant Landing Site

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)
![Status](https://img.shields.io/badge/status-learning_project-orange?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Restoran Website** is a four-page restaurant website built with **Laravel 13, Blade and Tailwind CSS 4**. It has an elegant cream-and-gold design, a full-screen photo hero, a priced menu, a team page and a contact page with a map. The interface is in **Uzbek** (prices in so'm).

> ℹ️ This is a front-end / Blade practice project. All content (dishes, prices, team, address) is **written directly in the Blade views**: there is no database model, admin panel or real booking yet. The contact form only shows a browser alert and sends nothing.

![Restoran Website home page](./screenshots/home.png)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#️-getting-started)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

- 🏠 **Home page** — full-screen photo hero with *Menyuni ko'rish* / *Bog'lanish* buttons, a three-card "Why us" section and four favourite dishes.
- 📜 **Menu** — two columns (*Milliy taomlar* — Uzbek dishes, *Yevropa oshxonasi* — European dishes) with descriptions and prices, plus a drinks grid. 14 items in total.
- 👨‍🍳 **Team** — four staff cards with photo, role and short bio.
- 📍 **Contact** — message form, address, phone numbers, opening hours, email, an embedded Google Map and social icons.
- 🧭 **Sticky header** — translucent blurred navbar; the current page is highlighted on desktop, in the mobile menu and in the footer.
- 📱 **Responsive** — burger menu on phones, grids from one column up to four on desktop.
- 🚫 **Custom 404 page** in the same style, with a link back home.
- 🎨 **Design tokens** — `gold`, `dark`, `cream`, `softgray` colours and Inter + Playfair Display fonts defined once in Tailwind's `@theme`.

## 👀 Screenshots

| Home | Menu |
| :---: | :---: |
| ![Home](./screenshots/home.png) | ![Menu](./screenshots/menu.png) |
| **Team** | **Contact** |
| ![Team](./screenshots/team.png) | ![Contact](./screenshots/contact.png) |
| **404 page** | |
| ![404](./screenshots/404.png) | |

| Mobile — home | Mobile — navigation | Mobile — menu |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.png" alt="Mobile home" width="240"> | <img src="./screenshots/mobile-menu-nav.png" alt="Mobile navigation" width="240"> | <img src="./screenshots/mobile-menu.png" alt="Mobile menu page" width="240"> |

## 🧭 How to Use

| URL | Page |
| --- | --- |
| `/` | Home (*Bosh sahifa*) |
| `/menu` | Menu with prices (*Menyu*) |
| `/team` | Our team (*Jamoa*) |
| `/contact` | Contact and map (*Aloqa*) — the *Stol band qilish* (book a table) button also leads here |
| anything else | Custom 404 page |

To change the content, edit the Blade views:

- dishes and prices → `resources/views/menu.blade.php`
- hero, "why us" cards, favourite dishes → `resources/views/home.blade.php`
- staff → `resources/views/team.blade.php`
- address, phones, map, social links → `resources/views/contact.blade.php`
- restaurant name, navigation, footer → `resources/views/layouts/app.blade.php`
- colours and fonts → the `@theme` block in `resources/css/app.css`

## 🛠️ Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-restaurant-website.git
cd laravel-restaurant-website
```

### 2️⃣ Install and set up

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

The pages do not read the database. Laravel still stores sessions and cache in it by default, so either set up MySQL in `.env`, or use SQLite:

```bash
# in .env: DB_CONNECTION=sqlite
touch database/database.sqlite
php artisan migrate
```

### 3️⃣ Run it

```bash
composer run dev   # server + queue + logs + Vite together
# or simply
php artisan serve
```

Open <http://localhost:8000>.

> 💡 The layout loads the Vite bundle only when `public/build/manifest.json` (after `npm run build`) or `public/hot` (while `npm run dev` runs) exists. Without either, the pages render unstyled.

### 🧪 Tests

```bash
php artisan test
```

## 📂 Project Structure

```
laravel-restaurant-website/
├── resources/
│   ├── css/app.css                 # Tailwind CSS 4 entry + @theme colours/fonts
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php   # Sticky header, mobile menu, footer
│       ├── home.blade.php          # Hero, "why us", favourite dishes
│       ├── menu.blade.php          # Uzbek + European dishes, drinks
│       ├── team.blade.php          # Staff cards
│       ├── contact.blade.php       # Form, contact details, Google Map
│       └── errors/404.blade.php    # Custom 404 page
├── routes/web.php                  # /, /menu, /team, /contact
├── screenshots/                    # Images used in this README
├── tests/
└── vite.config.js
```

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

Photos are loaded from [Unsplash](https://unsplash.com); fonts from Google Fonts.

## 🤝 Contributing

Contributions are welcome! Good next steps for this project:

- move dishes and categories into `Dish` / `Category` models with migrations and seeders, and render the menu with `@foreach`;
- make the contact form real: a controller with validation that stores messages or table bookings;
- add a small admin panel to edit the menu and team;
- add Russian and English translations with Laravel's localisation;
- match the home page photos to the dish names and add feature tests for every route.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
