# Marketplace API Sync

Laravel application that imports marketplace data from external REST API endpoints and stores it in MySQL.

## Features

- Import Stocks
- Import Incomes
- Import Sales
- Import Orders
- API key authentication
- Pagination support
- Laravel Artisan command importer

## Technologies

- PHP 8.1
- Laravel
- MySQL
- REST API

## Endpoints

- /api/stocks
- /api/incomes
- /api/sales
- /api/orders

## Import Command

php artisan app:import-api-data

## Notes

Large imports may encounter API-side rate limiting (HTTP 429) or timeouts. Retry and throttling logic was added to reduce failures.

## Marketplace API Sync (Рус)

Laravel-приложение для получения данных из внешнего REST API и сохранения их в базу данных MySQL.

## Проект демонстрирует:

- Интеграцию с REST API
- Авторизацию по API-ключу
- Обработку JSON-ответов
- Работу с пагинацией
- Создание миграций базы данных
- Использование моделей Eloquent
- Импорт данных через Artisan-команды Laravel

## Импортируемые сущности

- Склады
- Доходы
- Продажи
- Заказы

## Используемые технологии

- PHP 8.1
- Laravel
- MySQL
- REST API

## Возможности

- Получение данных из внешнего API
- Сохранение данных в MySQL
- Поддержка пагинации
- Авторизация через секретный ключ
- Базовая обработка таймаутов и повторных запросов
- Автоматизированный импорт через Artisan-команду

## Таблицы базы данных

- stocks
- incomes
- sales
- orders

## Запуск импорта

php artisan app:import-api-data
Примечание

При больших объёмах данных внешний API может периодически возвращать ошибки таймаута или HTTP 429 (Too Many Requests). Для повышения стабильности были добавлены повторные попытки запросов и задержки между ними.
