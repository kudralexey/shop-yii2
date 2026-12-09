# shop-yii2

Минимальное приложение на Yii2 (каталог товаров), которое запускается в Docker.

## Состав

- `app`: PHP 8.3 + Apache, код приложения
- `db`: MySQL 8.0 (данные в volume `db_data`)

## Запуск

```bash
cp .env.example .env
docker compose up -d --build
```

Приложение: http://localhost:8080

При старте контейнер `app` ждёт базу и сам применяет миграции (создаётся таблица `product` с тестовыми товарами).

## Полезные команды

```bash
docker compose logs -f app
docker compose exec app php yii migrate
docker compose exec app php yii migrate/create имя_миграции
docker compose down        # остановить
docker compose down -v     # остановить и удалить данные БД
```

После изменения кода пересоберите образ: `docker compose up -d --build`.

## Настройки

Все параметры задаются в `.env` (см. `.env.example`). Перед использованием вне разработки обязательно смените пароли и `COOKIE_VALIDATION_KEY`, а `YII_DEBUG` поставьте в `0`.
