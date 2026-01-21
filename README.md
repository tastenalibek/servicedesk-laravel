# ServiceDesk - Система управления заявками

Laravel 12 приложение для управления заявками с разделением ролей (пользователь/администратор).

## 🚀 Технологии

- **PHP 8.3+**
- **Laravel 12**
- **MySQL 8.0**
- **TailwindCSS**
- **Laravel Sail (Docker)**
- **Laravel Breeze** (аутентификация)

## 📋 Возможности

### Для пользователей:
- ✅ Регистрация и авторизация
- ✅ Создание заявок в ServiceDesk
- ✅ Просмотр своих заявок
- ✅ Редактирование заявок в статусе "Новая"
- ✅ Удаление своих заявок

### Для администраторов:
- ✅ Просмотр всех заявок
- ✅ Изменение статуса заявок (новая, в обработке, выполнена, отклонена)
- ✅ Назначение исполнителей
- ✅ Полное редактирование любых заявок
- ✅ Статистика по заявкам

## 🛠️ Установка и запуск

### Требования
- Docker Desktop
- Git

### Шаг 1: Клонирование репозитория

```bash
git clone <your-repository-url>
cd servicedesk
```

### Шаг 2: Установка зависимостей и запуск

```bash
# Установка зависимостей через Sail
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs

# Копирование .env файла
cp .env.example .env

# Запуск Docker контейнеров
./vendor/bin/sail up -d

# Генерация ключа приложения
./vendor/bin/sail artisan key:generate

# Запуск миграций и сидеров
./vendor/bin/sail artisan migrate --seed

# Установка NPM зависимостей
./vendor/bin/sail npm install

# Сборка фронтенда
./vendor/bin/sail npm run build
```

### Шаг 3: Доступ к приложению

Откройте в браузере: **http://localhost**

## 👤 Тестовые аккаунты

После запуска `php artisan db:seed` будут созданы следующие пользователи:

| Роль | Email | Пароль |
|------|-------|--------|
| Администратор | admin@servicedesk.local | password |
| Пользователь | user@servicedesk.local | password |
| Пользователь | maria@servicedesk.local | password |

## 🗂️ Структура проекта

```
servicedesk/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── TicketController.php          # Контроллер заявок для пользователей
│   │   │   └── Admin/
│   │   │       └── TicketController.php      # Контроллер админ-панели
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php           # Проверка прав админа
│   ├── Models/
│   │   ├── User.php                          # Модель пользователя
│   │   └── Ticket.php                        # Модель заявки
│   └── Policies/
│       └── TicketPolicy.php                  # Политики доступа к заявкам
├── database/
│   ├── migrations/                           # Миграции БД
│   └── seeders/
│       └── UserSeeder.php                    # Заполнение тестовых пользователей
├── resources/
│   └── views/
│       ├── tickets/                          # Страницы заявок для пользователей
│       └── admin/tickets/                    # Админ-панель
└── routes/
    └── web.php                               # Маршруты приложения
```

## 📊 База данных

### Таблица `users`
- id, name, email, password
- **role** (user/admin) - роль пользователя
- email_verified_at, created_at, updated_at

### Таблица `tickets`
- id
- title - название заявки
- category - категория
- priority (low/medium/high) - приоритет
- description - описание
- user_id - автор заявки
- assigned_to - исполнитель (nullable)
- status (new/in_progress/completed/rejected) - статус
- deadline - срок выполнения
- created_at, updated_at

## 🧪 Тестирование

```bash
# Запуск тестов (если есть)
./vendor/bin/sail artisan test

# Проверка синтаксиса PHP
find app -name "*.php" -exec php -l {} \;
```

## 🔧 Полезные команды

```bash
# Запуск контейнеров
./vendor/bin/sail up -d

# Остановка контейнеров
./vendor/bin/sail down

# Просмотр логов
./vendor/bin/sail logs

# Доступ к MySQL
./vendor/bin/sail mysql

# Очистка кэша
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan route:clear
./vendor/bin/sail artisan view:clear

# Пересоздание базы данных
./vendor/bin/sail artisan migrate:fresh --seed
```

## 📦 Экспорт базы данных

```bash
# Создать дамп базы данных
./vendor/bin/sail mysql servicedesk -u sail -p > dump.sql
# Пароль: password
```

## 🚀 CI/CD

Проект использует GitHub Actions для автоматической проверки кода при каждом push:

- ✅ Проверка PHP синтаксиса
- ✅ Установка зависимостей
- ✅ Запуск миграций
- ✅ Сборка фронтенда
- ✅ Запуск тестов

## 📝 Лицензия

Этот проект создан в учебных целях.

## 👨‍💻 Автор

Alibek Tasten SE-2314

---

## ❓ Возможные проблемы

### Ошибка "Port already in use"
```bash
# Остановите все запущенные контейнеры
./vendor/bin/sail down
docker ps
```

### Ошибка прав доступа
```bash
chmod -R 777 storage bootstrap/cache
```

### Не применяются стили
```bash
./vendor/bin/sail npm run build
```