<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';

function iniciarSessaoSegura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (headers_sent()) {
        throw new RuntimeException('Nao foi possivel iniciar a sessao.');
    }

    $caminhoSessao = session_save_path();
    if ($caminhoSessao === '' || !is_dir($caminhoSessao) || !is_writable($caminhoSessao)) {
        $caminhoAlternativo = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . 'jota-imoveis-sessions';

        if (!is_dir($caminhoAlternativo) && !mkdir($caminhoAlternativo, 0700, true) && !is_dir($caminhoAlternativo)) {
            throw new RuntimeException('Nao foi possivel preparar o armazenamento da sessao.');
        }

        session_save_path($caminhoAlternativo);
    }

    $conexaoSegura = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $conexaoSegura,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if (!session_start()) {
        throw new RuntimeException('Nao foi possivel iniciar a sessao.');
    }
}

function estaLogado(): bool
{
    iniciarSessaoSegura();

    return isset(
        $_SESSION['usuario_id'],
        $_SESSION['usuario_nome'],
        $_SESSION['usuario_usuario'],
        $_SESSION['usuario_nivel']
    );
}

function usuarioLogado(): ?array
{
    if (!estaLogado()) {
        return null;
    }

    return [
        'id' => $_SESSION['usuario_id'],
        'nome' => $_SESSION['usuario_nome'],
        'usuario' => $_SESSION['usuario_usuario'],
        'nivel' => $_SESSION['usuario_nivel'],
    ];
}

function exigirLogin(): void
{
    if (!estaLogado()) {
        header('Location: login.php');
        exit;
    }
}

function fazerLogin(string $usuario, string $senha): bool
{
    iniciarSessaoSegura();

    $consulta = conectarBanco()->prepare(
        'SELECT id, nome, usuario, senha_hash, nivel
         FROM usuarios_admin
         WHERE usuario = :usuario AND ativo = 1
         LIMIT 1'
    );
    $consulta->execute(['usuario' => trim($usuario)]);
    $administrador = $consulta->fetch();

    if (!$administrador || !password_verify($senha, $administrador['senha_hash'])) {
        return false;
    }

    $atualizacao = conectarBanco()->prepare(
        'UPDATE usuarios_admin SET ultimo_login = CURRENT_TIMESTAMP WHERE id = :id'
    );
    $atualizacao->execute(['id' => $administrador['id']]);

    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $administrador['id'];
    $_SESSION['usuario_nome'] = (string) $administrador['nome'];
    $_SESSION['usuario_usuario'] = (string) $administrador['usuario'];
    $_SESSION['usuario_nivel'] = (string) $administrador['nivel'];

    return true;
}

function fazerLogout(): void
{
    iniciarSessaoSegura();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => $parametros['secure'],
            'httponly' => $parametros['httponly'],
            'samesite' => $parametros['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}
