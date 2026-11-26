<div align="center">

# 🔗 LinkUp

**Mini social network for developers (Laravel)**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=fff) ![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=fff) ![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=fff) ![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=fff) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=fff)

[👩‍💻 Author](https://github.com/razaane)

</div>

---

## 📌 About

LinkUp is a lightweight social platform where developers create a profile and **search for other members**. It was built to practise Laravel authentication, profile management and search.

> 🎓 Built during my training at **YouCode (UM6P) · Full Stack Web Development**.

## ✨ Features

- 🔐 Registration & login (Laravel Breeze)
- 👤 Profile with pseudo, bio and photo
- 🔎 Member search
- 🎨 Blade + Tailwind CSS interface

## 🛠️ Tech Stack

`Laravel` · `PHP` · `Blade` · `Tailwind CSS` · `MySQL`

## 🚀 Getting Started

```bash
git clone https://github.com/razaane/LinkUp.git
cd LinkUp
composer install && npm install
cp .env.example .env
php artisan key:generate
# configure DB_* variables in .env, then:
php artisan migrate
npm run dev
php artisan serve   # http://127.0.0.1:8000
```

## 📁 Project Structure

```text
LinkUp/
├── app/
│   ├── Http/
│   ├── Models/
│   ├── Providers/
│   └── View/
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── .gitignore
├── resources/
│   └── views/
├── routes/
│   ├── auth.php
│   ├── console.php
│   └── web.php
├── .styleci.yml
└── CHANGELOG.md
```

## 👩‍💻 Author

**Razane Wakhidi** · MERN Stack & Full Stack Developer · Safi, Morocco 🇲🇦

[![GitHub](https://img.shields.io/badge/GitHub-razaane-181717?style=flat-square&logo=github)](https://github.com/razaane)
[![Email](https://img.shields.io/badge/Email-wakhidirazane%40gmail.com-7C3AED?style=flat-square&logo=gmail&logoColor=white)](mailto:wakhidirazane@gmail.com)

> 💼 Open to work: MERN / Full Stack roles, internships & freelance.
