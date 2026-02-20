# Quick Start Guide

## Попередні вимоги

- Docker та Docker Compose
- АБО PHP 8.2+, Composer, Node.js 20+, MySQL

## Запуск з Docker

1. Клонуйте/відкрийте проєкт
2. Запустіть:
```bash
docker-compose up -d
```

3. Виконайте міграції та заповніть базу тестовими даними:
```bash
docker exec -it invoice_backend php artisan migrate --seed
```

4. Відкрийте в браузері:
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000

## Запуск без Docker

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

## Заповнення тестовими даними

Після виконання міграцій база даних буде порожньою. Для заповнення тестовими інвойсами виконайте:

**З Docker:**
```bash
docker exec -it invoice_backend php artisan db:seed
```

**Без Docker:**
```bash
cd backend
php artisan db:seed
```

Це створить 20 реалістичних інвойсів з різними статусами. Детальніше про сідінг див. у [README.md](README.md#сідінг-тестових-даних-invoices).

## Тестування

```bash
cd backend
php artisan test
```
