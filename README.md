# Сучасні фреймворки вебпрограмування — Музей

Лабораторні роботи з дисципліни «Сучасні фреймворки вебпрограмування».
Обрана тема (з лаби №3): **№16 «Музей»** — система для зберігання інформації про зали, виставки, експонати, відвідувачів та квитки.

Проєкт реалізовано паралельно на **Symfony 6.4** та **Laravel 11** в одному репозиторії. Починаючи з 3-ї лабораторної, кожна робота винесена в окрему гілку і продовжує код попередньої.

## Гілки репозиторію

| Гілка | Зміст |
|---|---|
| `main` | **Лаби №1–2:** встановлення Symfony 6.4 і Laravel 11, налаштування Xdebug, тестовий `TestController` та базові CRUD-операції (`ProductController`) |
| `lab3` | **Лаба №3:** підключення MySQL 8.0, 5 пов'язаних таблиць для теми «Музей» на кожен фреймворк, 5 окремих CRUD-контролерів |
| `lab4` | **Лаба №4:** фільтрація по кожному полю всіх 5 таблиць і пагінація з `page` та `itemsPerPage` |
| `lab5` | **Лаба №5:** JWT-автентифікація, 3 ролі (`Client`, `Manager`, `Admin`) і контроль доступу до всіх CRUD-операцій |

## Структура проєкту

```text
symfony/   — проєкт на Symfony 6.4 (Doctrine ORM, LexikJWTAuthenticationBundle)
laravel/   — проєкт на Laravel 11 (Eloquent ORM, php-open-source-saver/jwt-auth)
```

Вимоги до середовища: **PHP 8.2+** (з розширеннями `pdo_mysql`, `openssl`, `xdebug`), **Composer**, **Symfony CLI**, **Node.js / npm**, **MySQL 8.0**.

---

## Налаштування бази даних (MySQL)

Для кожного фреймворку використовується окрема база даних (`museum_symfony` та `museum_laravel`) і спільний користувач `museum_user`:

```sql
CREATE DATABASE museum_symfony CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE museum_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'museum_user'@'localhost' IDENTIFIED BY 'museum123';
CREATE USER 'museum_user'@'127.0.0.1' IDENTIFIED BY 'museum123';

GRANT ALL PRIVILEGES ON museum_symfony.* TO 'museum_user'@'localhost';
GRANT ALL PRIVILEGES ON museum_laravel.* TO 'museum_user'@'localhost';
GRANT ALL PRIVILEGES ON museum_symfony.* TO 'museum_user'@'127.0.0.1';
GRANT ALL PRIVILEGES ON museum_laravel.* TO 'museum_user'@'127.0.0.1';

FLUSH PRIVILEGES;
```

### Схема бази даних (тема №16 «Музей»)

| # | Таблиця | Поля | Зв'язки |
|---|---|---|---|
| 1 | `halls` | `id`, `name`, `floor`, `capacity` | `1 → N` `exhibitions` |
| 2 | `exhibitions` | `id`, `title`, `description`, `start_date`, `end_date`, `hall_id` | `N → 1` `halls`; `1 → N` `exhibits`, `tickets` |
| 3 | `exhibits` | `id`, `name`, `era`, `author`, `exhibition_id` | `N → 1` `exhibitions` |
| 4 | `visitors` | `id`, `full_name`, `email`, `phone` | `1 → N` `tickets` |
| 5 | `tickets` | `id`, `visitor_id`, `exhibition_id`, `price`, `visit_date`, `status` | `N → 1` `visitors`, `N → 1` `exhibitions` |
| + | `users` | `id`, `name`, `email`, `password`, `roles` / `role` | облікові записи для JWT (з `lab5`) |

```mermaid
erDiagram
    halls ||--o{ exhibitions : hosts
    exhibitions ||--o{ exhibits : contains
    exhibitions ||--o{ tickets : sold_for
    visitors ||--o{ tickets : buys
```

Усі зовнішні ключі налаштовані з `ON DELETE CASCADE`.

---

## Запуск проєктів (Windows PowerShell)

### Symfony 6.4
```powershell
cd symfony
composer install
php bin\console doctrine:migrations:migrate --no-interaction
php bin\console lexik:jwt:generate-keypair   # тільки на гілці lab5 (ключі не зберігаються в git)
symfony server:start --no-tls
```
Сервер працює на `http://127.0.0.1:8000`.

### Laravel 11
```powershell
cd laravel
composer install
Copy-Item .env.example .env
php artisan key:generate
# прописати DB_CONNECTION=mysql, DB_DATABASE=museum_laravel, DB_USERNAME=museum_user, DB_PASSWORD=museum123 та JWT_SECRET у .env
php artisan migrate
php artisan serve
```
Сервер працює на `http://127.0.0.1:8000` (API доступне під префіксом `/api`).

---

## CRUD API (з `lab3`)

Для кожної таблиці створено окремий контролер (`HallController`, `ExhibitionController`, `ExhibitController`, `VisitorController`, `TicketController`).

| Метод | Symfony | Laravel | Дія |
|---|---|---|---|
| `GET` | `/{resource}` | `/api/{resource}` | Отримати список (з фільтрами та пагінацією) |
| `GET` | `/{resource}/{id}` | `/api/{resource}/{id}` | Отримати один запис |
| `POST` | `/{resource}` | `/api/{resource}` | Створити запис |
| `PUT` / `PATCH` | `/{resource}/{id}` | `/api/{resource}/{id}` | Оновити запис |
| `DELETE` | `/{resource}/{id}` | `/api/{resource}/{id}` | Видалити запис |

`{resource}`: `halls`, `exhibitions`, `exhibits`, `visitors`, `tickets`.
Зв'язки передаються через ID в JSON-тілі: `hall_id`, `exhibition_id`, `visitor_id`.

---

## Фільтрація та пагінація (з `lab4`)

`GET`-списки всіх 5 сутностей підтримують фільтрацію **по кожному полю таблиці**:
- текстові поля — пошук за входженням (`LIKE '%...%'`);
- числові поля, дати, статуси та зовнішні ключі (`id`, `hall_id`, `exhibition_id`, `visitor_id`) — точний збіг (`=`).

| Ресурс | Доступні параметри фільтрації |
|---|---|
| `halls` | `id`, `name`, `floor`, `capacity` |
| `exhibitions` | `id`, `title`, `description`, `start_date`, `end_date`, `hall_id` |
| `exhibits` | `id`, `name`, `era`, `author`, `exhibition_id` |
| `visitors` | `id`, `full_name`, `email`, `phone` |
| `tickets` | `id`, `visitor_id`, `exhibition_id`, `price`, `visit_date`, `status` |

Пагінація: `?page=1&itemsPerPage=10` (за замовчуванням `page=1`, `itemsPerPage=10`, максимум `100`).

Приклад запиту:
```text
GET /api/tickets?status=active&visitor_id=1&page=1&itemsPerPage=2
```

Формат відповіді:
```json
{
  "data": [ ... ],
  "pagination": {
    "page": 1,
    "itemsPerPage": 2,
    "totalItems": 3,
    "totalPages": 2
  }
}
```

---

## JWT-автентифікація та ролі (з `lab5`)

- **Symfony:** `lexik/jwt-authentication-bundle` (RS256, `security.yaml` + `AccessDeniedHandler`).
- **Laravel:** `php-open-source-saver/jwt-auth` (HS256, guard `api` + `RoleMiddleware`).

Для доступу до захищених маршрутів передається заголовок:
```text
Authorization: Bearer <token>
```

### Маршрути автентифікації

| Метод | Symfony | Laravel | Доступ | Опис |
|---|---|---|---|---|
| `POST` | `/register` | `/api/register` | публічний | Реєстрація (`name`, `email`, `password`, `role`), повертає JWT-токен |
| `POST` | `/login` | `/api/login` | публічний | Вхід (`email`, `password`), повертає JWT-токен |
| `GET` | `/me` | `/api/me` | з токеном | Дані поточного користувача |
| `POST` | — | `/api/logout` | з токеном | Вихід (інвалідація токена в Laravel) |

### Права доступу по ролях (`Admin > Manager > Client`)

| Операція | Без токена | `Client` | `Manager` | `Admin` |
|---|---|---|---|---|
| `POST /register`, `POST /login` | Так | Так | Так | Так |
| `GET` (усі 5 таблиць) + `GET /me` | `401` | Так | Так | Так |
| `POST /tickets` (купівля квитка) | `401` | Так | Так | Так |
| `POST`, `PUT`, `PATCH` (інші таблиці та оновлення квитків) | `401` | `403` | Так | Так |
| `DELETE` (усі 5 таблиць) | `401` | `403` | `403` | Так |
