## Laravel Movies & Genres API - Laravel 11 | PHP 8.3

Установка

## 1 Клонировать репозиторий и перейти в проект:

git clone https://github.com/alexe196/film.loc.git

cd project

## 2 Установить зависимости:
composer install

php artisan key:generate

## 3 Создать .env и настроить подключение к БД:

cp .env.example .env
php artisan key:generate

## 4 Выполнить миграции и заполнить тестовыми данными:

php artisan migrate

php artisan migrate --seed

## 5 Создать символическую ссылку для хранения постеров:

php artisan storage:link

## 6 Запустить локальный сервер:

php artisan serve

## Веб-интерфейс

Жанры:

/genres – список, добавление, редактирование, удаление жанров

Фильмы:

/movies – список фильмов с постерами, жанрами, статусом

Добавление/редактирование фильмов с выбором жанров и загрузкой постера
Отдельная кнопка для публикации черновиков

## Сидеры

GenreSeeder – добавляет базовые жанры (Action, Drama, Comedy и т.д.)

MovieSeeder – создаёт несколько тестовых фильмов с рандомными жанрами


## REST API
## Жанры Метод	URL	Описание

GET	/api/genres	Список всех жанров

GET	/api/genres/{id}	Список всех фильмов в жанре (пагинация)

## Фильмы
## Метод	URL	Описание

GET	/api/movies	Список всех фильмов (пагинация)

GET	/api/movies/{id}	Детали фильма

POST	/api/movies	Создать фильм (черновик, постер опционально)

PUT/PATCH	/api/movies/{id}	Обновить фильм

DELETE	/api/movies/{id}	Удалить фильм

POST	/api/movies/{id}/publish	Опубликовать фильм

