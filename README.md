# Todo List API

RESTful API для управления списком задач на базе Yii2 Framework.

## Описание

Проект представляет собой RESTful API для управления задачами (to-do list) с возможностью:
- Создания новых задач
- Получения списка всех задач
- Получения информации о конкретной задаче
- Обновления задачи
- Обновления статуса задачи
- Удаления задачи

API документировано через Swagger UI с возможностью тестирования прямо в браузере.

## Технологии

- **PHP 8.2** с FPM
- **Yii2 Framework**
- **MySQL 8.0**
- **Nginx**
- **Docker & Docker Compose**
- **Swagger UI** для документации API

## Требования

- Docker >= 17.04
- Docker Compose
- Git

## Быстрый старт

### 1. Клонирование репозитория

```bash
git clone <repository-url>
cd task_him
```

### 2. Настройка переменных окружения

Создайте файл `.env` в корне проекта:

```bash
# User ID и Group ID для синхронизации с хостом (получить: id -u и id -g)
USER_ID=1000
GROUP_ID=1000

# Префикс для имен контейнеров и сетей
PROJECT_PREFIX=project

# MySQL настройки
MYSQL_ROOT_PASSWORD=rootpassword
MYSQL_DATABASE=projectdb
MYSQL_USER=projectuser
MYSQL_PASSWORD=projectpassword

# Настройки базы данных для приложения
DB_HOST=mysql
DB_NAME=projectdb
DB_USER=projectuser
DB_PASSWORD=projectpassword
```

**Важно:** Убедитесь, что `USER_ID` и `GROUP_ID` соответствуют вашему пользователю на хосте для корректной работы с файлами.

### 3. Сборка и запуск контейнеров

```bash
# Сборка образов
docker-compose build

# Запуск контейнеров
docker-compose up -d
```

### 4. Установка зависимостей

```bash
# Установка Composer зависимостей
docker-compose exec php composer install
```

### 5. Применение миграций

```bash
# Применение миграций базы данных
docker-compose exec php php yii migrate --interactive=0
```

### 6. Проверка работы

Откройте в браузере:
- **Swagger UI (документация API)**: http://localhost:8080
- **API**: http://localhost:8080/api/tasks

## Структура проекта

```
task_him/
├── config/              # Конфигурационные файлы
│   ├── db.php          # Настройки базы данных
│   └── web.php         # Конфигурация веб-приложения
├── controllers/        # Контроллеры
│   ├── TaskController.php    # REST контроллер для задач
│   └── SwaggerController.php # Контроллер для Swagger UI
├── models/             # Модели
│   └── Task.php        # Модель задачи
├── migrations/         # Миграции базы данных
├── views/              # Представления
│   └── swagger/        # Swagger UI
├── docker/             # Docker конфигурации
│   ├── nginx/         # Конфигурация Nginx
│   └── php/           # Конфигурация PHP
├── docker-compose.yml  # Docker Compose конфигурация
├── Dockerfile          # Образ PHP
└── .env               # Переменные окружения
```

## API Endpoints

### Получить список всех задач
```http
GET /api/tasks
```

### Получить информацию о задаче
```http
GET /api/tasks/{id}
```

### Создать новую задачу
```http
POST /api/tasks
Content-Type: application/json

{
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending"
}
```

### Обновить задачу
```http
PUT /api/tasks/{id}
Content-Type: application/json

{
  "title": "Обновленная задача",
  "description": "Новое описание",
  "status": "in_progress"
}
```

### Обновить статус задачи
```http
PATCH /api/tasks/{id}/status
Content-Type: application/json

{
  "status": "completed"
}
```

### Удалить задачу
```http
DELETE /api/tasks/{id}
```

## Статусы задач

- `pending` - В ожидании
- `in_progress` - В процессе
- `completed` - Завершено

## Примеры использования

### Создание задачи через curl

```bash
curl -X POST http://localhost:8080/api/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Изучить Yii2",
    "description": "Изучить основы фреймворка Yii2",
    "status": "pending"
  }'
```

### Получение всех задач

```bash
curl http://localhost:8080/api/tasks
```

### Обновление статуса

```bash
curl -X PATCH http://localhost:8080/api/tasks/1/status \
  -H "Content-Type: application/json" \
  -d '{"status": "completed"}'
```

## Полезные команды

### Работа с контейнерами

```bash
# Просмотр логов
docker-compose logs -f

# Остановка контейнеров
docker-compose down

# Перезапуск контейнеров
docker-compose restart

# Просмотр статуса контейнеров
docker-compose ps
```

### Работа с базой данных

```bash
# Подключение к MySQL
docker-compose exec mysql mysql -u projectuser -pprojectpassword projectdb

# Откат последней миграции
docker-compose exec php php yii migrate/down

# Просмотр истории миграций
docker-compose exec php php yii migrate/history
```

### Работа с Composer

```bash
# Установка пакета
docker-compose exec php composer require package/name

# Обновление зависимостей
docker-compose exec php composer update

# Просмотр установленных пакетов
docker-compose exec php composer show
```

### Выполнение команд в PHP контейнере

```bash
# Вход в контейнер
docker-compose exec php bash

# Выполнение PHP команды
docker-compose exec php php yii <command>
```

## Настройка

### Изменение портов

По умолчанию:
- **Nginx**: 8080
- **MySQL**: 3306

Для изменения портов отредактируйте `docker-compose.yml`:

```yaml
nginx:
  ports:
    - "8080:80"  # Измените 8080 на нужный порт

mysql:
  ports:
    - "3306:3306"  # Измените 3306 на нужный порт
```

### Изменение префикса проекта

В файле `.env` измените:
```
PROJECT_PREFIX=myproject
```

Это изменит имена контейнеров и сетей.

## Решение проблем

### Проблемы с правами доступа

Если возникают проблемы с созданием/редактированием файлов:

1. Проверьте `USER_ID` и `GROUP_ID` в `.env`:
   ```bash
   id -u  # USER_ID
   id -g  # GROUP_ID
   ```

2. Пересоберите контейнеры:
   ```bash
   docker-compose down
   docker-compose build --no-cache
   docker-compose up -d
   ```

### Проблемы с подключением к базе данных

1. Убедитесь, что контейнер MySQL запущен:
   ```bash
   docker-compose ps
   ```

2. Проверьте переменные окружения в `.env`:
   - `DB_HOST=mysql`
   - `DB_NAME`, `DB_USER`, `DB_PASSWORD` должны совпадать с настройками MySQL

3. Проверьте логи MySQL:
   ```bash
   docker-compose logs mysql
   ```

### Очистка данных

Для полной очистки (включая базу данных):

```bash
docker-compose down -v
```

**Внимание:** Это удалит все данные из базы данных!

## Разработка

### Структура базы данных

Таблица `tasks`:
- `id` - ID задачи (primary key)
- `title` - Название задачи (required)
- `description` - Описание задачи (optional)
- `status` - Статус задачи (pending, in_progress, completed)
- `created_at` - Дата создания (timestamp)
- `updated_at` - Дата обновления (timestamp)

### Создание новой миграции

```bash
docker-compose exec php php yii migrate/create create_new_table
```

### Отладка

В режиме разработки доступны:
- **Gii** (генератор кода): http://localhost:8080/gii
- **Debug Toolbar**: автоматически отображается на страницах

## Лицензия

BSD-3-Clause
