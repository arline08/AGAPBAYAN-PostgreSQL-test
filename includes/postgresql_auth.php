<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/postgresql.php';
require_once __DIR__ . '/auth.php';

function authenticate_pg_staff(
    string $email,
    string $password
): ?array {

    $email = strtolower(trim($email));

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 160 ||
        $password === ''
    ) {
        return null;
    }

    $pdo = pg_db('auth');

    $stmt = $pdo->prepare(
        'SELECT *
         FROM public.get_login_account(
             CAST(? AS VARCHAR)
         )'
    );

    $stmt->execute([$email]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        !$account ||
        !password_verify(
            $password,
            (string) $account['password_hash']
        )
    ) {
        return null;
    }

    if (!in_array(
        $account['role'],
        ['admin', 'health_worker'],
        true
    )) {
        return null;
    }

    return [
        'id' => (int) $account['id'],
        'name' => $account['name'],
        'email' => $account['email'],
        'role' => $account['role'],
        'auth_backend' => 'postgresql'
    ];
}