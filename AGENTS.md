# Component Database

## Пакет

Composer-пакет `triangle/database`, PHP `^8.2`. Следуй существующим границам компонента и его контрактам с Triangle Engine и Illuminate Database.

## Проверки

```sh
composer test
```

В `composer.json` эта команда проверяет совместимость конфигурации MySQL и запускает SQLite integration test. CI также проверяет Composer manifest, аудит зависимостей и синтаксис PHP.

## Ограничения

Не предполагай наличие отдельной тестовой или lint-команды. Перед запуском тестов проверь их фактические требования. Не меняй README и другой незапрошенный WIP.
