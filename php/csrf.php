<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function gerarTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function campoCsrf(): string
{
    $token = htmlspecialchars(gerarTokenCsrf(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function validarTokenCsrf(mixed $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Compatibilidade com o fluxo de login existente.
function csrfToken(): string
{
    return gerarTokenCsrf();
}

function validarCsrf(mixed $token): bool
{
    return validarTokenCsrf($token);
}
