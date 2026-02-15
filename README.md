# Каталог книг

Каталог книг и авторов, 
подписка гостя по телефону на автора, 
уведомление по SMS при добавлении новой книги автора, 
отчёт ТОП-10 авторов за выбранный год.

## Стек
- PHP 8.3
- Yii2 
- MySQL / MariaDB
- Composer
- OpenServer (Nginx)

## Функциональность

### Гость
- Просмотр списка книг и авторов
- ![guestBooks](docs/images/guestBooks.jpg)
- ![guestAuthors](docs/images/guestAuthors.jpg)
- Просмотр карточки книги/автора
- Оформление подписки по телефону на автора
- ![smsPilot](docs/images/smsPilot.jpg)

### Администратор
Тестовый логин администратора:

login: admin

password: admin

- CRUD авторов
- ![adminAuthors](docs/images/adminAuthors.jpg)
- CRUD книг
- ![adminBooks](docs/images/adminBooks.jpg)

### Отчёт
 `/report/top-authors?year=YYYY` — ТОП-10 авторов по количеству книг за год издания.


## Разработка в OpenServer (Nginx + PHP 8.1)

### 1) Настройки OpenServer
**Настройки. Модули**:
- PHP: `8.3`
- `Nginx` (1.23)
- MySQL/MariaDB (10)

### 2) Папка проекта
Положи проект в домены OpenServer:
`C:\OSPanel\domains\book-catalog\`

### 3) Установка зависимостей (Composer)

Открой терминал в корне проекта и выполни:

```bat
composer install
```

### 4) Создай БД
- Создай БД, например: book_catalog
- Подключение к БД в config/db.php


### 5) Накати миграции

Открой терминал в корне проекта:

```bat
php yii migrate
```

### 6) Открытие страницы
Перезапусти OpenServer и открой:
`http://book-catalog/`

### 7) Настройки SMSPilot

Параметры в config/params.php: