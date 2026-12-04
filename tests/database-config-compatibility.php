<?php declare(strict_types=1);

/**
 * @package     Triangle Database Component Tests
 * @link        https://github.com/Triangle-org/Database
 * @author      Ivan Zorin <creator@localzet.com>
 * @copyright   Copyright © 2016-2026 Localzet Group. All rights reserved.
 * @license     AGPL-3.0-or-later
 */

function env(string $key, mixed $default = null): mixed
{
    return $key === 'MYSQL_ATTR_SSL_CA' ? 'test-ca.pem' : $default;
}

require dirname(__DIR__) . '/vendor/autoload.php';

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if ($severity === E_DEPRECATED) {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }

    return false;
});

$configuration = require dirname(__DIR__) . '/src/Config/database.php';

if (extension_loaded('pdo_mysql')) {
    $mysqlOptions = $configuration['connections']['mysql']['options'];
    $sslCaOption = defined('Pdo\\Mysql::ATTR_SSL_CA')
        ? constant('Pdo\\Mysql::ATTR_SSL_CA')
        : PDO::MYSQL_ATTR_SSL_CA;

    if (!array_key_exists($sslCaOption, $mysqlOptions)) {
        throw new RuntimeException('The MySQL SSL CA option was not configured.');
    }
}

restore_error_handler();
fwrite(STDOUT, "DATABASE_CONFIG_PHP_COMPATIBILITY=ok\n");
