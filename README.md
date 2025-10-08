# Queue Messenger - Система рассылки сообщений

Система для массовой рассылки текстовых сообщений через Email и Telegram с использованием очередей Laravel и Redis.

## Особенности

- ✅ Рассылка через Email (MAIL_MAILER=log)
- ✅ Рассылка через Telegram Bot API (mock/локальный адрес)
- ✅ Асинхронная обработка через Laravel Queues + Redis
- ✅ Архитектура с использованием SOLID принципов
- ✅ RESTful API для управления рассылками
- ✅ Консольные команды для запуска рассылок
- ✅ Form Requests для валидации
- ✅ API Resources для контроля возвращаемых данных
- ✅ Два уровня Jobs: DispatchMessagesJob → SendMessageToUserJob
- ✅ Swagger/OpenAPI документация

## Требования

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Redis
- Laravel 12

## Установка

### 1. Клонировать репозиторий

```bash
git clone <repository-url>
cd QueueMessenger
```

### 2. Установить зависимости

```bash
composer install
```

### 3. Установить Redis (если еще не установлен)

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install redis-server
sudo systemctl start redis-server
sudo systemctl enable redis-server
```

**MacOS:**
```bash
brew install redis
brew services start redis
```

Проверить работу Redis:
```bash
redis-cli ping
# Должен ответить: PONG
```

### 4. Настроить окружение

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Настроить базу данных в .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=queue_messenger
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Настроить Redis и очереди в .env

```env
QUEUE_CONNECTION=redis

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

CACHE_STORE=redis
```

### 7. Настроить Mail (логирование)

```env
MAIL_MAILER=log
```

### 8. Настроить Telegram (фейковый API для тестирования)

```env
TELEGRAM_BOT_TOKEN=fake-token-12345
TELEGRAM_API_URL=http://localhost:9000/bot
```

### 9. Настроить Swagger (опционально)

```env
L5_SWAGGER_CONST_HOST=http://localhost:8000
```

### 10. Запустить миграции и сидеры

```bash
php artisan migrate:fresh --seed
```

Это создаст:
- 8 тестовых пользователей (с email, telegram_id, или оба)
- 4 тестовых сообщения

## Использование

### Запуск Queue Worker

**Запустить обработчик очередей в терминале:**

```bash
php artisan queue:work redis --tries=3 --timeout=60
```

### Swagger API Documentation

**Интерактивная документация API доступна по адресу:**

```
http://localhost:8000/api/documentation
```

Здесь можно:
- Просмотреть все доступные endpoints
- Увидеть параметры запросов и ответов
- Протестировать API прямо из браузера

**Сгенерировать документацию заново:**
```bash
php artisan l5-swagger:generate
```

### API Endpoints

Базовый URL: `/api/v1`

#### 1. Получить список сообщений

```bash
GET /api/v1/messages?per_page=15
```

#### 2. Получить конкретное сообщение

```bash
GET /api/v1/messages/1
```

#### 3. Создать новое сообщение

```bash
POST /api/v1/messages
Content-Type: application/json

{
    "subject": "Test Subject",
    "body": "Test message body"
}
```

#### 4. Отправить рассылку

```bash
POST /api/v1/messages/dispatch
Content-Type: application/json

{
    "message_id": 1,
    "channel": "email",
    "user_ids": [1, 2, 3]
}
```

**Параметры:**
- `message_id` (обязательно) - ID сообщения для отправки
- `channel` (обязательно) - `email` или `telegram`
- `user_ids` (опционально) - массив ID пользователей. Если не указан - отправка всем пользователям с соответствующим контактом

### Консольные команды

#### Отправить рассылку через консоль

```bash
# Отправить всем пользователям с email, где 1 ID сообщения 
php artisan message:send 1 email

# Отправить всем пользователям с telegram_id
php artisan message:send 1 telegram

# Отправить конкретным пользователям с email
php artisan message:send 1 email --user_ids=1  --user_ids=3

# Отправить конкретным пользователям с telegram
php artisan message:send 1 telegram --user_ids=2  --user_ids=5
```

### Принципы архитектуры проекта

#### Чистая архитектура с разделением ответственностей

**1. SOLID принципы (полная реализация)**

- **Single Responsibility Principle (SRP)**
  - `MessageController` - только HTTP слой, прием запросов
  - `MessageService` - вся бизнес-логика (CRUD, валидация, выбор пользователей)
  - `DispatchMessagesJob` - только диспетчеризация задач
  - `SendMessageToUserJob` - только вызов сервиса для отправки
  - Каждый канал (`EmailChannel`, `TelegramChannel`) - только отправка через свой канал

- **Open/Closed Principle (OCP)**
  - Легко добавить новый канал (WhatsApp, SMS) без изменения существующего кода
  - Новый канал = новый класс, реализующий `MessageChannelInterface`

- **Liskov Substitution Principle (LSP)**
  - Все каналы взаимозаменяемы через `MessageChannelInterface`

- **Interface Segregation Principle (ISP)**
  - `MessageChannelInterface` - минимальный интерфейс: `canSend()` и `send()`
  - `MessageServiceInterface` - публичный контракт сервиса

- **Dependency Inversion Principle (DIP)** ⭐
  - Контроллер зависит от `MessageServiceInterface`
  - Каналы внедряются через `MessageChannelInterface`
  - Service Container Laravel управляет зависимостями
  - Регистрация в `AppServiceProvider`

**2. Dependency Injection через Service Container**

**4. Паттерны проектирования**

- **Strategy Pattern** - выбор канала отправки через интерфейс
- **Service Layer Pattern** - бизнес-логика изолирована в сервисах
- **Repository Pattern** (через Eloquent ORM)
- **Dependency Injection Pattern** - все зависимости через конструктор

**5. Лучшие практики Laravel**

- ✅ **Form Requests** - валидация в отдельных классах
- ✅ **API Resources** - контроль возвращаемых данных
- ✅ **PHPDoc аннотации** - документирование моделей с `@property`
- ✅ **Тонкие контроллеры** - без бизнес-логики
- ✅ **Тонкие джобы** - только вызов сервиса
- ✅ **Service Container** - управление зависимостями

## Логи

### Email логи

Email сообщения логируются в:
```
storage/logs/laravel.log
```

Пример лога:
```
[2025-10-07 11:00:00] local.INFO: Email sent successfully to user 1 (john@example.com)
```

### Telegram логи

Попытки отправки в Telegram также логируются с информацией об успехе/неудаче:
```
[2025-10-07 11:00:01] local.INFO: Telegram message sent successfully to user 2 (telegram_id: 123456789)
```

### Мониторинг очереди

Проверить количество джобов в очереди Redis:
```bash
redis-cli
> LLEN queues:default
```

## Production Setup

### Supervisor (рекомендуется для production)

Supervisor автоматически управляет процессами воркеров, перезапускает их при падении и позволяет запустить несколько воркеров для параллельной обработки.


### Примечание о Telegram рассылке

Используется **фейковый Telegram API** (`http://localhost:9000/bot`).

**В логах будут ошибки подключения - это нормально и ожидаемо:**

```
local.ERROR: Failed to send Telegram message to user X: cURL error 7: Failed to connect to localhost port 9000
```

Это показывает что:
- ✅ Система правильно формирует HTTP запросы к Telegram API
- ✅ Обработка ошибок работает корректно
- ✅ Логирование настроено правильно
- ✅ Архитектура готова к интеграции с реальным API

**Для production нужно:**

1. Создать реального Telegram бота через [@BotFather](https://t.me/BotFather)
2. Получить токен и установить в `.env`:
   ```env
   TELEGRAM_BOT_TOKEN=your_real_bot_token
   TELEGRAM_API_URL=https://api.telegram.org/bot
   ```
3. Проверить что у пользователей указаны реальные Telegram Chat ID

