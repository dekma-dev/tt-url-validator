# Развёртывание проекта

## Требования

- PHP >= 8.1 (curl, gd, mbstring, pdo_mysql)
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache с mod_rewrite

## Установка

### 1. Клонировать репозиторий

```bash
git clone <url> shortlinks
cd shortlinks
```

### 2. Установить зависимости

```bash
composer install
```

### 3. Создать базу данных

```sql
CREATE DATABASE shortlinks CHARACTER SET utf8 COLLATE utf8_general_ci;
```

### 4. Настроить подключение к БД

`config/db.php`:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=shortlinks',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
];
```

### 5. Применить миграции

```bash
php yii migrate
```

### 6. Настроить веб-сервер

VirtualHost для Apache:

```apache
<VirtualHost *:80>
    ServerName shortlinks.local
    DocumentRoot "/path/to/project/web"

    <Directory "/path/to/project/web">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Добавить в `hosts`:

```
127.0.0.1 shortlinks.local
```

### 7. Открыть в браузере

```
http://shortlinks.local
```

## Структура БД

### Таблица `link`

| Поле         | Тип         | Описание                |
|--------------|-------------|-------------------------|
| id           | int PK      | Автоинкремент           |
| original_url | text        | Исходный URL            |
| code         | varchar(10) | Уникальный короткий код |
| clicks       | int         | Счётчик переходов       |
| created_at   | int         | Время создания (UNIX)   |

### Таблица `click_log`

| Поле       | Тип         | Описание               |
|------------|-------------|------------------------|
| id         | int PK      | Автоинкремент          |
| link_id    | int FK      | Ссылка на таблицу link |
| ip         | varchar(45) | IP-адрес пользователя  |
| created_at | int         | Время перехода (UNIX)  |

## Стек

- Yii2 Basic 2.0.54
- MySQL / MariaDB
- jQuery
- Bootstrap 5
- chillerlan/php-qrcode 6.0
