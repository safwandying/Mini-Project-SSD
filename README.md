# 🛡️ SecureShop — OWASP-Compliant Laravel E-Commerce Application

> **IKB 21503 Secure Software Development | UniKL MIIT**

---

## 📋 Project Description

SecureShop is a fully functional, security-hardened e-commerce web application built with **Laravel 11 (PHP)**. It demonstrates OWASP Top 10 mitigations, ASVS compliance, Role-Based Access Control, secure CRUD operations, and audit logging — all aligned with SSDF secure development practices.

---

## 👥 Team Members

| Name | Student ID | Role |
|------|-----------|------|
| Member 1 | - | Development / Functionality |
| Member 2 | - | Security Testing |
| Member 3 | - | Mitigation & Bug Fixes |
| Member 4 | - | CI/CD & GitHub Management |

---

## 🔐 Security Features Summary

| Feature | Implementation |
|---------|---------------|
| Input Validation | Laravel Form Requests + regex rules |
| Authentication | Laravel Auth + bcrypt hashing |
| Session Management | Secure cookies, session timeout, CSRF |
| RBAC | Middleware: `AdminMiddleware`, `UserMiddleware` |
| SQL Injection Prevention | Eloquent ORM (no raw queries) |
| XSS Prevention | Blade `{{ }}` auto-escaping |
| CSRF Protection | `@csrf` token on all forms |
| Error Handling | Custom 403/404/500 error pages |
| File Upload Security | MIME check, UUID rename, outside webroot |
| Sensitive Data | bcrypt passwords, `.env` secrets, no plaintext logs |
| Security Headers | `SecurityHeadersMiddleware` (CSP, X-Frame, HSTS) |
| Audit Logging | `AuditLog` model — logins, actions, failures |
| Dependency Scanning | `composer audit` / Snyk |

---

## ⚙️ Requirements

- PHP >= 8.2
- Composer >= 2.x
- MySQL 8.x / MariaDB
- Node.js >= 18 (for Vite/assets)
- [Laragon](https://laragon.org/) (recommended for Windows) or XAMPP / Docker

---

## 🚀 Installation Steps

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/secureshop.git
cd secureshop
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` — set your DB credentials (see `.env.example`).

### 5. Run Database Migrations & Seed
```bash
php artisan migrate --seed
```

### 6. Build Frontend Assets
```bash
npm run build
```

### 7. Start the Server
```bash
php artisan serve
```
Visit: **http://localhost:8000**

---

## 🔑 Default Credentials (Seeded)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@secureshop.com | Admin@1234! |
| User | user@secureshop.com | User@1234! |

> ⚠️ Change these immediately in production.

---

## 📁 Dependencies

See `composer.json` for PHP packages and `package.json` for JS packages.

Key packages:
- `laravel/framework` ^11.0
- `laravel/breeze` ^2.0 (auth scaffolding)
- `spatie/laravel-permission` (RBAC)

---

## 📸 Screenshots

*(Add screenshots of your running application here)*

---

## 🧪 Running Security Tests

```bash
# Static analysis
./vendor/bin/phpstan analyse
# Or use SonarLint in VS Code / PHPStorm

# Dependency audit
composer audit

# Dynamic: run OWASP ZAP against http://localhost:8000
```
