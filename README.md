# 🛒 Checkoutly

A modern, lightweight **Point of Sale (POS)** web application built with **Laravel**, **PostgreSQL**, and containerized with **Docker** to streamline retail transactions, manage inventory, and monitor daily sales revenue.

![Status](https://img.shields.io/badge/status-in%20development-yellow)
![License](https://img.shields.io/badge/license-MIT-blue)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)
![Nginx](https://img.shields.io/badge/Nginx-009639?logo=nginx&logoColor=white)

---

## ✨ Features

- **Fast Checkout (Cashier):** Clean, intuitive cart interface for quick transactions and automatic change calculation.
- **Inventory Management:** Add, edit, and track product stock levels, categories, and pricing.
- **Receipt Generation:** Generate printable transaction receipts for customers.
- **Sales Reporting:** Daily and monthly revenue summaries to track business performance.
- **Role-Based Access:** Separate access levels for Admin (full control) and Cashier (transactions only).

---

## 📸 Screenshots

| Login Page | Dashboard | POS Cashier |
| :---: | :---: | :---: |
| ![Login](docs/screenshots/login.png) | ![Dashboard](docs/screenshots/dashboard.png) | ![POS](docs/screenshots/pos.png) |


---

## 🛠️ Tech Stack

- **Backend:** PHP + Laravel
- **Frontend:** Blade
- **Database:** PostgreSQL
- **Containerization:** Docker
- **Web Server:** Nginx (via container)
- **Version Control:** Git & GitHub

---

## 🚀 Getting Started

### Prerequisites
Make sure you have the following installed on your machine:
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (with Docker Compose)
- [Git](https://git-scm.com/)

### Installation (with Docker)

1. **Clone the repository**
   ```bash
   git clone [https://github.com/username/checkoutly.git](https://github.com/username/checkoutly.git)
   cd checkoutly
   ```

2. **Copy the environment file**
   ```bash
   cp .env.example .env
   ```
   *(Make sure your database configuration in `.env` uses `DB_CONNECTION=pgsql` and `DB_PORT=5432`, and matches the PostgreSQL service credentials defined in `compose.yaml`.)*

3. **Build and start the containers**
   ```bash
   docker compose up -d --build
   ```

4. **Install dependencies & generate application key**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   ```

5. **Run database migrations & seeders**
   ```bash
   docker compose exec app php artisan migrate --seed
   ```

6. **Access the application**
   Open your browser and go to:
   ```text
   http://localhost:8000
   ```
   *(Adjust the port according to your `compose.yaml` configuration.)*

---

## 🧰 Useful Docker Commands

| Command | Description |
| :--- | :--- |
| `docker compose up -d` | Start all containers in the background |
| `docker compose down` | Stop and remove all containers |
| `docker compose exec app php artisan <cmd>` | Run Artisan commands inside the container |
| `docker compose logs -f` | View live logs from all services |

---

## 📂 Project Structure

```text
checkoutly/
├── app/                # Models, Controllers, Middleware, and application logic
├── bootstrap/          # Framework bootstrap files & cache
├── config/             # Application configuration files
├── database/           # Migrations, factories, and seeders
├── public/             # Public entry point (index.php) & compiled assets
├── resources/          # Views (Blade), CSS, and JS assets
├── routes/             # Web and API routes
├── storage/            # Logs, cached views, and uploaded files
├── tests/              # Automated unit and feature tests
├── .env.example        # Environment variable template
├── .gitignore          # Git ignored files configuration
├── artisan             # Laravel command-line interface
├── compose.yaml        # Docker Compose services configuration
├── composer.json       # PHP dependencies & scripts
├── composer.lock       # Locked PHP dependency versions
└── README.md           # Project documentation
```

---

## 🗺️ Roadmap

- [x] Laravel, PostgreSQL & Docker environment setup
- [ ] Database schema & migrations
- [ ] User authentication & role management (Admin / Cashier)
- [ ] Product & category CRUD
- [ ] POS checkout & receipt printing
- [ ] Export sales report to PDF/Excel

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

## 👤 Author

**Reza Ramdani**
- GitHub: [@rezrmdni](https://github.com/rezrmdni)
