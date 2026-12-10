<?php
declare(strict_types=1);

function pg_db(string $role): PDO
{
    static $connections = [];

    $allowedRoles = [
        'auth',
        'admin',
        'health_worker',
        'guest',
        'resident_auth'
    ];

    if (!in_array($role, $allowedRoles, true)) {
        throw new RuntimeException('Invalid database role.');
    }

    if (isset($connections[$role])) {
        return $connections[$role];
    }

    $path = dirname(__DIR__, 3)
        . '/agapbayan-private/database_credentials.php';

    if (!is_file($path)) {
        throw new RuntimeException(
            'Database configuration not found.'
        );
    }

    $config = require $path;

    $account = $config[$role];

    $dsn = "pgsql:host={$config['host']};"
         . "port={$config['port']};"
         . "dbname={$config['database']}";

    $connections[$role] = new PDO(
        $dsn,
        $account['username'],
        $account['password'],
        [
            PDO::ATTR_ERRMODE =>
                PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES =>
                false
        ]
    );

    return $connections[$role];
}