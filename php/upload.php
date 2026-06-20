<?php
declare(strict_types=1);

const DIRETORIO_UPLOAD_IMOVEIS = __DIR__ . '/../uploads/imoveis/';
const DIRETORIO_UPLOAD_CORRETORES = __DIR__ . '/../uploads/corretores/';
const DIRETORIO_UPLOAD_SITE = __DIR__ . '/../uploads/site/';
const TAMANHO_MAXIMO_IMAGEM = 5 * 1024 * 1024;

function salvarImagemImovel(array $arquivo): ?string
{
    $erro = (int) ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($erro === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($erro !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Não foi possível receber a imagem enviada.');
    }

    $tamanho = (int) ($arquivo['size'] ?? 0);
    if ($tamanho <= 0 || $tamanho > TAMANHO_MAXIMO_IMAGEM) {
        throw new InvalidArgumentException('A imagem deve ter no máximo 5 MB.');
    }

    $nomeOriginal = (string) ($arquivo['name'] ?? '');
    $extensaoOriginal = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
    if (!in_array($extensaoOriginal, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        throw new InvalidArgumentException('Arquivo inválido. Envie uma imagem JPG, PNG ou WEBP.');
    }

    $temporario = (string) ($arquivo['tmp_name'] ?? '');
    if ($temporario === '' || !is_uploaded_file($temporario)) {
        throw new InvalidArgumentException('O arquivo enviado não é válido.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temporario);
    $extensoesPorMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensoesPorMime[$mime]) || getimagesize($temporario) === false) {
        throw new InvalidArgumentException('Arquivo inválido. Envie uma imagem JPG, PNG ou WEBP.');
    }

    if (!is_dir(DIRETORIO_UPLOAD_IMOVEIS)
        && !mkdir(DIRETORIO_UPLOAD_IMOVEIS, 0755, true)
        && !is_dir(DIRETORIO_UPLOAD_IMOVEIS)) {
        throw new RuntimeException('Não foi possível preparar a pasta de uploads.');
    }

    $nomeSeguro = bin2hex(random_bytes(16)) . '.' . $extensoesPorMime[$mime];
    $destino = DIRETORIO_UPLOAD_IMOVEIS . $nomeSeguro;
    if (!move_uploaded_file($temporario, $destino)) {
        throw new RuntimeException('Não foi possível salvar a imagem enviada.');
    }

    return 'uploads/imoveis/' . $nomeSeguro;
}

function salvarImagemHero(array $arquivo): ?string
{
    $erro = (int) ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($erro === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($erro !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Não foi possível receber a imagem enviada.');
    }

    $tamanho = (int) ($arquivo['size'] ?? 0);
    if ($tamanho <= 0 || $tamanho > TAMANHO_MAXIMO_IMAGEM) {
        throw new InvalidArgumentException('A imagem deve ter no máximo 5 MB.');
    }

    $nomeOriginal = (string) ($arquivo['name'] ?? '');
    $extensaoOriginal = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
    if (!in_array($extensaoOriginal, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        throw new InvalidArgumentException('Arquivo inválido. Envie uma imagem JPG, PNG ou WEBP.');
    }

    $temporario = (string) ($arquivo['tmp_name'] ?? '');
    if ($temporario === '' || !is_uploaded_file($temporario)) {
        throw new InvalidArgumentException('O arquivo enviado não é válido.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temporario);
    $extensoesPorMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($extensoesPorMime[$mime]) || getimagesize($temporario) === false) {
        throw new InvalidArgumentException('Arquivo inválido. Envie uma imagem JPG, PNG ou WEBP.');
    }

    if (!is_dir(DIRETORIO_UPLOAD_SITE)
        && !mkdir(DIRETORIO_UPLOAD_SITE, 0755, true)
        && !is_dir(DIRETORIO_UPLOAD_SITE)) {
        throw new RuntimeException('Não foi possível preparar a pasta de uploads.');
    }

    $nomeSeguro = bin2hex(random_bytes(16)) . '.' . $extensoesPorMime[$mime];
    $destino = DIRETORIO_UPLOAD_SITE . $nomeSeguro;
    if (!move_uploaded_file($temporario, $destino)) {
        throw new RuntimeException('Não foi possível salvar a imagem enviada.');
    }

    return 'uploads/site/' . $nomeSeguro;
}

function removerImagemHero(?string $caminho): void
{
    if ($caminho === null) {
        return;
    }

    $caminho = str_replace('\\', '/', trim($caminho));
    if (!preg_match('#^uploads/site/[a-f0-9]{32}\.(?:jpg|png|webp)$#', $caminho)) {
        return;
    }

    $arquivo = __DIR__ . '/../' . $caminho;
    if (is_file($arquivo)) {
        @unlink($arquivo);
    }
}

function normalizarListaArquivos(array $arquivos): array
{
    if (!isset($arquivos['name']) || !is_array($arquivos['name'])) {
        return [];
    }

    $lista = [];
    foreach ($arquivos['name'] as $indice => $nome) {
        $lista[] = [
            'name' => $nome,
            'type' => $arquivos['type'][$indice] ?? '',
            'tmp_name' => $arquivos['tmp_name'][$indice] ?? '',
            'error' => $arquivos['error'][$indice] ?? UPLOAD_ERR_NO_FILE,
            'size' => $arquivos['size'][$indice] ?? 0,
        ];
    }

    return $lista;
}

function removerImagemLocal(?string $caminho): void
{
    if ($caminho === null) {
        return;
    }

    $caminho = str_replace('\\', '/', trim($caminho));
    if (!preg_match('#^uploads/imoveis/[a-zA-Z0-9._-]+$#', $caminho)) {
        return;
    }

    $arquivo = __DIR__ . '/../' . $caminho;
    if (is_file($arquivo)) {
        @unlink($arquivo);
    }
}
