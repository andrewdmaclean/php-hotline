# PHP Hotline

A **demo project** built for my talk at [Carolina Code Conference](https://carolinacodeconf.com/), showcasing how to implement the same application using **multiple PHP frameworks** — Laravel, Leaf, Slim, and plain (Vanilla) PHP.

The goal is to help developers compare approaches, patterns, and developer experience across frameworks while keeping the business logic consistent.

---

## 📋 Overview

This repo contains **four separate implementations** of the same simple hotline application:

- **`laravel/`** – Built with the Laravel framework
- **`leaf/`** – Using the lightweight Leaf PHP framework
- **`slim/`** – Implemented with Slim microframework
- **`vanilla/`** – A pure PHP version with no framework dependencies

Each version handles the same features but uses different routing, structure, and tooling to demonstrate trade-offs.

---

## 🚀 Getting Started

You’ll need:

- PHP **8.1+**
- [Composer](https://getcomposer.org/)
- (Optional) A local web server (e.g., Valet, XAMPP) or PHP's built-in server

### Clone the repo

```bash
git clone https://github.com/andrewdmaclean/php-hotline.git
cd php-hotline
```

### Run a specific implementation

Pick one of the implementations and install dependencies:

**Laravel**
```bash
cd laravel
composer install
php artisan serve
```

**Leaf**
```bash
cd leaf
composer install
php -S localhost:8000 -t public
```

**Slim**
```bash
cd slim
composer install
php -S localhost:8000 -t public
```

**Vanilla PHP**
```bash
cd vanilla
php -S localhost:8000
```

Then visit `http://localhost:8000` in your browser.

---

## 🎯 What You'll Learn

- How different PHP frameworks handle:
  - Routing
  - Request/response handling
  - Project structure
  - Dependency management
- The trade-offs between **full-stack frameworks** vs **microframeworks** vs **no framework**

---

## 🛠 For the Talk

This repo supports the **"PHP Hotline"** live coding demo from my Carolina Code Conference presentation.

📺 Slides / Recording (coming soon)

---

## 🤝 Contributing

This is a learning resource — feel free to fork it, play with it, or add more framework examples!

---

## 📄 License

MIT License — see [LICENSE](LICENSE) for details.
