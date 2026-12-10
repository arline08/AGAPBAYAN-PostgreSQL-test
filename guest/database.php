<?php
function guest_db(string $role = 'guest'): PDO {
    $c = require dirname(__DIR__, 3).'/agapbayan-private/database_credentials.php';
    $a = $c[$role];
    return new PDO("pgsql:host={$c['host']};port={$c['port']};dbname={$c['database']}", $a['username'], $a['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
}
