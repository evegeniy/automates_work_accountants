# Invoice Management System

Full-stack система для автоматизації роботи бухгалтерів з інвойсами.

## Технічний стек

### Backend
- PHP 8.2+
- Laravel 11
- MySQL 8.0

### Frontend
- Nuxt 4 (SPA режим)
- Vue 3.5
- TypeScript
- TailwindCSS 4
- vee-validate + zod для валідації форм

## Швидкий старт

### З Docker

```bash
docker-compose up -d
```

Backend буде доступний на `http://localhost:8000`
Frontend буде доступний на `http://localhost:3000`

### Без Docker

#### Backend
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

#### Frontend
```bash
cd frontend
npm install
npm run dev
```

## API Endpoints

- `GET /api/invoices` - Список інвойсів (відсортовані за created_at desc)
- `GET /api/invoices/{id}` - Деталі інвойсу
- `POST /api/invoices` - Створити інвойс
- `PUT /api/invoices/{id}` - Оновити інвойс (тільки для pending статусу)

## Відповіді на питання

### 1. Як ти структурував frontend і backend?

#### Backend структура:
- **Repository Pattern**: Абстрактний `BaseRepository` та інтерфейси (`RepositoryInterface`, `InvoiceRepositoryInterface`) для інкапсуляції роботи з БД
- **Service Layer**: Сервіси (`InvoiceService`) містять бізнес-логіку, валідацію сум та дат
- **Form Requests**: Окремі класи для валідації (`StoreInvoiceRequest`, `UpdateInvoiceRequest`)
- **API Resources**: Готова структура для форматування відповідей (InvoiceResource)

#### Frontend структура:
- **Composables**: Використання `useFetch` для роботи з API
- **TypeScript**: Строга типізація через інтерфейси (`Invoice`)
- **Component-based**: Переіспользувані компоненти (`StatusBadge`)

### 2. Які компроміси ти зробив і чому?

1. **SPA замість SSR**: Обрано SPA режим для Nuxt, оскільки:
   - Швидша розробка
   - Простіший деплой

2. **Auto-increment ID замість UUID**: 
   - Простіше для реалізації
   - Краща продуктивність БД
   - Менше місця для зберігання

### 3. Що б ти покращив у production-версії?

1. **Безпека**:
   - Аутентифікація та авторизація (Laravel Sanctum)
   - Rate limiting для API
   - CORS налаштування

2. **Продуктивність**:
   - Кешування (Redis)
   - Пагінація для списку інвойсів
   - Eager loading для зв'язків
   - Оптимізація запитів до БД

3. **Моніторинг та логування**:
   - Structured logging (Monolog)
   - Error tracking (Sentry)
   - Performance monitoring

4. **UX покращення**:
   - Оптимістичні оновлення
   - Skeleton loaders
   - Toast notifications

5. **Архітектура**:
   - Queue для асинхронних задач
   - API versioning

### 4. Які UX edge cases ти врахував?

1. **Loading states**: 
   - Спиннери під час завантаження даних
   - Disabled кнопки під час відправки форми

2. **Error handling**:
   - Відображення помилок валідації

3. **Form validation**:
   - Real-time валідація через vee-validate
   - Автоматичний перерахунок gross_amount
   - Блокування редагування для non-pending інвойсів

4. **Navigation**:
   - Breadcrumbs (Back links)
   - Автоматичний redirect після успішного редагування

5. **Responsive design**:
   - Адаптивна верстка з TailwindCSS
   - Mobile-friendly інтерфейс

## Сідінг тестових даних (Invoices)
### Запуск сидінгу

#### Без Docker

**Варіант 1: Міграція + сидінг одночасно**
```bash
cd backend
php artisan migrate --seed
```

**Варіант 2: Окремо**
```bash
cd backend
php artisan migrate
php artisan db:seed
```

**Варіант 3: Тільки конкретний seeder**
```bash
cd backend
php artisan db:seed --class=InvoiceSeeder
```

#### З Docker

```bash
# Запуск контейнерів
docker-compose up -d

# Міграція + сидінг
docker exec -it invoice_backend php artisan migrate --seed

# Або окремо
docker exec -it invoice_backend php artisan migrate
docker exec -it invoice_backend php artisan db:seed
```

## Запуск тестів

```bash
cd backend
php artisan test
```
