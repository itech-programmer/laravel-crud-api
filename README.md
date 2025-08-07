# 📦 Laravel CRUD API (Users, Posts, Comments)

**Простое REST API для управления пользователями, постами и комментариями**

## 📌 Описание

`Laravel CRUD API` позволяет выполнять операции создания, чтения, обновления и удаления (CRUD) над тремя сущностями: **Пользователи**, **Посты**, **Комментарии**.

---

## 🏗 Архитектура данных

### 🔹 Основные сущности:

- **Users (Пользователи)** – имя и связанные посты/комментарии.
- **Posts (Посты)** – привязаны к пользователям и содержат текст.
- **Comments (Комментарии)** – привязаны к постам и пользователям.

---

## 🚀 Установка и запуск проекта
### 📥 Требования:
- Docker
- Make
- Docker Compose
-
### 📌 Установка

**1️⃣ Клонируем репозиторий:**

```bash
    https://github.com/itech-programmer/laravel-crud-api.git
    cd laravel-crud-api
```

**2️⃣ Запускаем проект**

```bash
    make start
```

**✅ Этот шаг:**

- Копирует .env.example в .env (если его нет).
- Поднимает контейнеры с Laravel и базой данных.
- Устанавливает зависимости через Composer.
- Запускает миграции и заполняет базу тестовыми данными.

**3️⃣ Проверяем статус контейнеров**

```bash
    docker-compose ps
```

### 📌 Полезные команды
**🟢 Запустить контейнеры**
```bash
    make up
```

**🔴 Остановить контейнеры**
```bash
    make down
```

**♻️ Перезапустить контейнеры**
```bash
    make restart
```

**♻📜 Просмотреть логи**
```bash
    make logs
```

**🛠 Войти в контейнер Laravel**
```bash
    make bash
```

**📦 Запустить миграции**
```bash
    make migrate
```

**🌱 Заполнить базу тестовыми данными**
```bash
    make seed
```

**🧪 Запустить тесты**
```bash
    make test
```

**⚡ Запуск artisan команд**
```bash
    make artisan cmd=migrate
```

**🎵 Запуск composer команд**
```bash
    make composer cmd=update
```

**🚀 Оптимизация кеша**
```bash
    make optimize
```

**🗑 Очистка кеша**
```bash
    make clear
```

---

### 🛠 Технические требования
- Язык: PHP 8.4
- Фреймворк: Laravel
- База данных: MySQL
- Тестирование: PHPUnit (Feature-тесты для всех API)

### 🔹 Архитектура:
- ✅ SOLID
- ✅ Dependency Injection
- ✅ DTO (Data Transfer Object)
- ✅ Сервисный слой (Service Layer)
- ✅ Репозитории (Repository Pattern)

## 📜 Postman-коллекция

Для удобного тестирования API можно использовать коллекцию Postman.  
Файл коллекции: `Laravel CRUD API.postman_collection.json` (находится в корне проекта).

## 🔖 Версия API
Текущая версия API: **v1**  
- Базовый URL: http://localhost:9000/api/v1
- Swagger UI: http://localhost:9000/api/documentation
```markdown
📌 **Внимание:** при обновлении API будет создано `/api/v2`.
```
