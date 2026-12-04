# Component Database

## Пакет

Composer-пакет `triangle/database`, PHP `^8.2`. Следуй существующим границам компонента и его контрактам с Triangle Engine и Illuminate Database.

## Проверки

```sh
composer test
```

В `composer.json` эта команда запускает `php tests/bootstrap.php`. CI также проверяет Composer manifest, аудит зависимостей и синтаксис PHP; тестовый скрипт вызывается, если объявлен.

## Ограничения

Не предполагай наличие отдельной тестовой или lint-команды. Перед запуском тестов проверь их фактические требования. Не меняй README и другой незапрошенный WIP.
