# Laravel CD Demo

Aplikasi web sederhana berbasis **Laravel** (PHP) sebagai bukti teknis bahwa sistem *Continuous Deployment* menggunakan GitHub Actions dapat diterapkan pada framework PHP selain Python/Flask.

## Stack Teknologi
- **Language:** PHP 8.3
- **Framework:** Laravel 12
- **Testing:** PHPUnit (via `php artisan test`)
- **Web Server:** Nginx + PHP-FPM
- **CI/CD:** GitHub Actions
- **Server:** VPS DigitalOcean (Ubuntu 24.04 LTS)

## Fitur
- ✅ REST API CRUD untuk Task Manager
- ✅ Endpoint `/api/health` untuk health check CI/CD
- ✅ 8 unit test dengan PHPUnit
- ✅ Pipeline CI/CD otomatis via GitHub Actions

## Endpoint API
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/` | Halaman utama |
| GET | `/api/health` | Health check (digunakan pipeline CI/CD) |
| GET | `/api/tasks` | Ambil semua task |
| POST | `/api/tasks` | Tambah task baru |
| PUT | `/api/tasks/{id}` | Toggle status task |
| DELETE | `/api/tasks/{id}` | Hapus task |

## Menjalankan Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
# Buka http://localhost:8000
```

## Menjalankan Unit Test
```bash
php artisan test
```

## Perbedaan Workflow vs Flask
| Komponen | Flask (Proyek Utama) | Laravel (Demo Ini) |
|----------|---------------------|---------------------|
| Setup | `setup-python` | `setup-php` |
| Install | `pip install` | `composer install` |
| Test | `pytest` | `php artisan test` |
| Server | Gunicorn + Systemd | PHP-FPM + Nginx |
| Restart | `systemctl restart flask-cd-project` | `systemctl restart php8.2-fpm` |

## GitHub Secrets yang Dibutuhkan
| Secret | Keterangan |
|--------|-----------|
| `VPS_HOST` | IP atau domain VPS |
| `VPS_USER` | Username SSH |
| `VPS_SSH_KEY` | Private key OpenSSH |

---
*Program Studi Teknologi Rekayasa Internet — Universitas Gadjah Mada*
