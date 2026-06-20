<?php
declare(strict_types=1);

const IDIOMAS_PUBLICOS = ['pt', 'es'];

$idiomaSolicitado = strtolower(trim((string) ($_GET['lang'] ?? '')));
$idiomaCookie = strtolower(trim((string) ($_COOKIE['jota_lang'] ?? '')));
$idiomaAtual = in_array($idiomaSolicitado, IDIOMAS_PUBLICOS, true)
    ? $idiomaSolicitado
    : (in_array($idiomaCookie, IDIOMAS_PUBLICOS, true) ? $idiomaCookie : 'pt');

if (in_array($idiomaSolicitado, IDIOMAS_PUBLICOS, true) && $idiomaSolicitado !== $idiomaCookie && !headers_sent()) {
    setcookie('jota_lang', $idiomaSolicitado, [
        'expires' => time() + 31536000,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
}

$arquivoIdioma = __DIR__ . '/../lang/' . $idiomaAtual . '.php';
$GLOBALS['jota_idioma'] = $idiomaAtual;
$GLOBALS['jota_traducoes'] = is_file($arquivoIdioma) ? require $arquivoIdioma : [];

function idiomaAtual(): string
{
    return (string) ($GLOBALS['jota_idioma'] ?? 'pt');
}

function idiomaHtml(): string
{
    return idiomaAtual() === 'es' ? 'es' : 'pt-BR';
}

function t(string $chave): string
{
    $traducoes = $GLOBALS['jota_traducoes'] ?? [];
    return is_array($traducoes) && isset($traducoes[$chave])
        ? (string) $traducoes[$chave]
        : $chave;
}

function urlComIdioma(string $url, array $parametros = []): string
{
    $fragmento = '';
    if (str_contains($url, '#')) {
        [$url, $fragmento] = explode('#', $url, 2);
        $fragmento = '#' . $fragmento;
    }

    [$caminho, $consulta] = array_pad(explode('?', $url, 2), 2, '');
    parse_str($consulta, $query);
    $query = array_merge($query, $parametros, ['lang' => idiomaAtual()]);

    return $caminho . '?' . http_build_query($query) . $fragmento;
}

function urlTrocarIdioma(string $idioma): string
{
    $idioma = in_array($idioma, IDIOMAS_PUBLICOS, true) ? $idioma : 'pt';
    $caminho = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    $query = $_GET;
    $query['lang'] = $idioma;

    return $caminho . '?' . http_build_query($query);
}

function urlHreflang(string $idioma): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $diretorio = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
    $base = ($https ? 'https' : 'http') . '://' . ($host !== '' ? $host : 'localhost');
    if ($diretorio !== '/' && $diretorio !== '.') {
        $base .= '/' . trim($diretorio, '/');
    }

    return $base . '/' . urlTrocarIdioma($idioma);
}
