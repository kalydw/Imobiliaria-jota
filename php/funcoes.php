<?php
declare(strict_types=1);

function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatarPreco(float|int|string $preco, string $moeda = 'USD'): string
{
    $simbolos = [
        'USD' => 'USD',
        'PYG' => 'Gs.',
        'BRL' => 'R$',
    ];
    $codigo = strtoupper($moeda);
    $simbolo = $simbolos[$codigo] ?? $codigo;

    return $simbolo . ' ' . number_format((float) $preco, 2, ',', '.');
}

function redirecionar(string $url): void
{
    if (preg_match('/[\r\n]/', $url)) {
        throw new InvalidArgumentException('URL de redirecionamento invalida.');
    }

    header('Location: ' . $url);
    exit;
}

function baseUrlSite(): string
{
    if (defined('BASE_URL') && trim((string) BASE_URL) !== '') {
        return rtrim((string) BASE_URL, '/');
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $esquema = $https ? 'https' : 'http';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $diretorio = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')));
    $diretorio = $diretorio === '/' || $diretorio === '.' ? '' : '/' . trim($diretorio, '/');

    return $esquema . '://' . ($host !== '' ? $host : 'localhost') . $diretorio;
}

function urlAbsolutaSite(string $caminho): string
{
    if (preg_match('#^https?://#i', $caminho)) {
        return $caminho;
    }

    return baseUrlSite() . '/' . ltrim($caminho, '/');
}

function urlSeoPublica(string $rota = '', ?string $idioma = null): string
{
    $url = rtrim(baseUrlSite(), '/') . '/';
    if ($rota !== '') {
        $url .= trim($rota, '/');
    }

    $idioma = $idioma ?? (function_exists('idiomaAtual') ? idiomaAtual() : 'pt');
    if ($idioma === 'es') {
        $url .= (str_contains($url, '?') ? '&' : '?') . 'lang=es';
    }

    return $url;
}

function slugLinkCurto(string $texto): string
{
    $textoAscii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto) : false;
    $texto = strtolower($textoAscii !== false ? $textoAscii : $texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    $texto = trim((string) $texto, '-');

    return $texto !== '' ? substr($texto, 0, 55) : 'imovel';
}

function obterOuCriarCodigoCurto(PDO $pdo, array $imovel): string
{
    $imovelId = (int) ($imovel['id'] ?? 0);
    if ($imovelId < 1) {
        throw new InvalidArgumentException('Imóvel inválido para compartilhamento.');
    }

    $buscar = $pdo->prepare('SELECT codigo FROM links_curtos WHERE imovel_id = :imovel_id LIMIT 1');
    $buscar->execute(['imovel_id' => $imovelId]);
    $codigoExistente = $buscar->fetchColumn();
    if (is_string($codigoExistente) && $codigoExistente !== '') {
        return $codigoExistente;
    }

    $base = slugLinkCurto((string) ($imovel['titulo'] ?? '') . ' ' . (string) ($imovel['regiao'] ?? ''));
    $codigoBase = substr($base, 0, 68) . '-' . $imovelId;
    $inserir = $pdo->prepare(
        'INSERT INTO links_curtos (imovel_id, codigo) VALUES (:imovel_id, :codigo)'
    );

    for ($tentativa = 0; $tentativa < 6; $tentativa++) {
        $sufixo = $tentativa === 0 ? '' : '-' . bin2hex(random_bytes(3));
        $codigo = substr($codigoBase, 0, 80 - strlen($sufixo)) . $sufixo;
        try {
            $inserir->execute(['imovel_id' => $imovelId, 'codigo' => $codigo]);
            return $codigo;
        } catch (PDOException $erro) {
            if ($erro->getCode() !== '23000') {
                throw $erro;
            }
            $buscar->execute(['imovel_id' => $imovelId]);
            $codigoExistente = $buscar->fetchColumn();
            if (is_string($codigoExistente) && $codigoExistente !== '') {
                return $codigoExistente;
            }
        }
    }

    throw new RuntimeException('Não foi possível gerar o link curto.');
}

function urlCurtaImovel(string $codigo): string
{
    return urlAbsolutaSite('s.php?c=' . rawurlencode($codigo));
}

function obterDadosDashboard(PDO $pdo): array
{
    $contagens = $pdo->query(
        "SELECT
            COUNT(*) AS total_imoveis,
            COALESCE(SUM(status = 'disponivel'), 0) AS imoveis_disponiveis,
            COALESCE(SUM(status = 'alugado'), 0) AS imoveis_alugados,
            COALESCE(SUM(status = 'reservado'), 0) AS imoveis_reservados,
            (SELECT COUNT(*) FROM clientes) AS total_clientes,
            (SELECT COUNT(*) FROM corretores) AS total_corretores,
            (SELECT COUNT(*) FROM contatos) AS total_contatos
         FROM imoveis"
    )->fetch();

    $ultimosImoveis = $pdo->query(
        'SELECT id, titulo, regiao, preco, moeda, status, criado_em
         FROM imoveis
         ORDER BY criado_em DESC, id DESC
         LIMIT 5'
    )->fetchAll();

    $ultimosContatos = $pdo->query(
        'SELECT nome, telefone, email, status, criado_em
         FROM contatos
         ORDER BY criado_em DESC, id DESC
         LIMIT 5'
    )->fetchAll();

    return [
        'contagens' => $contagens ?: [],
        'ultimos_imoveis' => $ultimosImoveis,
        'ultimos_contatos' => $ultimosContatos,
    ];
}

function formatarDataPainel(?string $data): string
{
    if ($data === null || $data === '') {
        return '-';
    }

    try {
        return (new DateTimeImmutable($data))->format('d/m/Y');
    } catch (Exception) {
        return '-';
    }
}

function formatarDataHoraPainel(?string $data): string
{
    if ($data === null || $data === '') {
        return '-';
    }

    try {
        return (new DateTimeImmutable($data))->format('d/m/Y H:i');
    } catch (Exception) {
        return '-';
    }
}

function imagemHeroPadrao(): string
{
    return 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600&q=80';
}

function obterImagemHero(PDO $pdo): ?string
{
    $consulta = $pdo->prepare(
        'SELECT imagem_hero FROM configuracoes ORDER BY id ASC LIMIT 1'
    );
    $consulta->execute();
    $imagem = $consulta->fetchColumn();

    return is_string($imagem) && trim($imagem) !== '' ? trim($imagem) : null;
}

function listarContatosAdmin(PDO $pdo): array
{
    $consulta = $pdo->prepare(
        'SELECT id, nome, telefone, email, assunto, mensagem, interesse, tipo_contato,
                data_reuniao, horario_reuniao, status, criado_em
         FROM contatos
         ORDER BY criado_em DESC, id DESC'
    );
    $consulta->execute();

    return $consulta->fetchAll();
}

function listarClientesAdmin(PDO $pdo): array
{
    $consulta = $pdo->prepare(
        'SELECT id, nome, telefone, email, documento, interesse, status, observacoes,
                criado_em, atualizado_em
         FROM clientes
         ORDER BY criado_em DESC, id DESC'
    );
    $consulta->execute();

    return $consulta->fetchAll();
}

function obterClienteAdmin(PDO $pdo, int $id): ?array
{
    $consulta = $pdo->prepare(
        'SELECT id, nome, telefone, email, documento, interesse, status, observacoes,
                criado_em, atualizado_em
         FROM clientes
         WHERE id = :id
         LIMIT 1'
    );
    $consulta->execute(['id' => $id]);
    $cliente = $consulta->fetch();

    return $cliente ?: null;
}

function listarImoveisAdmin(PDO $pdo, array $filtros = []): array
{
    $condicoes = [];
    $parametros = [];

    $busca = trim((string) ($filtros['busca'] ?? ''));
    if ($busca !== '') {
        $condicoes[] = '(titulo LIKE :busca_titulo OR endereco LIKE :busca_endereco)';
        $parametros['busca_titulo'] = '%' . $busca . '%';
        $parametros['busca_endereco'] = '%' . $busca . '%';
    }

    foreach (['status', 'regiao', 'tipo', 'faculdade_proxima'] as $campo) {
        $valor = trim((string) ($filtros[$campo] ?? ''));
        if ($valor !== '') {
            $condicoes[] = $campo . ' = :' . $campo;
            $parametros[$campo] = $valor;
        }
    }

    $destaque = (string) ($filtros['destaque'] ?? '');
    if ($destaque === '0' || $destaque === '1') {
        $condicoes[] = 'destaque = :destaque';
        $parametros['destaque'] = (int) $destaque;
    }

    $sql = 'SELECT id, titulo, tipo, finalidade, preco, moeda, regiao,
                   faculdade_proxima, status, destaque, imagem_principal, criado_em
            FROM imoveis';
    if ($condicoes) {
        $sql .= ' WHERE ' . implode(' AND ', $condicoes);
    }
    $sql .= ' ORDER BY criado_em DESC, id DESC';

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);

    return $consulta->fetchAll();
}

function obterOpcoesFiltrosImoveis(PDO $pdo): array
{
    $opcoes = [];
    foreach (['regiao', 'tipo', 'faculdade_proxima'] as $campo) {
        $consulta = $pdo->query(
            'SELECT DISTINCT ' . $campo . ' FROM imoveis WHERE ' . $campo . " <> '' ORDER BY " . $campo
        );
        $opcoes[$campo] = $consulta->fetchAll(PDO::FETCH_COLUMN);
    }

    return $opcoes;
}

function obterImovelAdmin(PDO $pdo, int $id): ?array
{
    $consulta = $pdo->prepare('SELECT * FROM imoveis WHERE id = :id LIMIT 1');
    $consulta->execute(['id' => $id]);
    $imovel = $consulta->fetch();

    return $imovel ?: null;
}

function obterFotosImovel(PDO $pdo, int $imovelId): array
{
    $consulta = $pdo->prepare(
        'SELECT id, caminho, ordem FROM imovel_fotos WHERE imovel_id = :imovel_id ORDER BY ordem, id'
    );
    $consulta->execute(['imovel_id' => $imovelId]);

    return $consulta->fetchAll();
}

function obterVideosImovel(PDO $pdo, int $imovelId): array
{
    $consulta = $pdo->prepare(
        'SELECT id, titulo, url, tipo, ordem
         FROM imovel_videos
         WHERE imovel_id = :imovel_id
         ORDER BY ordem, id'
    );
    $consulta->execute(['imovel_id' => $imovelId]);

    return $consulta->fetchAll();
}

function normalizarVideoImovel(string $titulo, string $url): array
{
    $titulo = trim($titulo);
    $url = trim($url);

    if ($titulo === '' || $url === '') {
        throw new InvalidArgumentException('Preencha o título e a URL de cada vídeo.');
    }
    if (mb_strlen($titulo) > 160 || strlen($url) > 2048) {
        throw new InvalidArgumentException('O título ou a URL do vídeo excede o tamanho permitido.');
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        throw new InvalidArgumentException('Informe uma URL de vídeo válida.');
    }

    $partes = parse_url($url);
    $esquema = strtolower((string) ($partes['scheme'] ?? ''));
    $host = strtolower((string) ($partes['host'] ?? ''));
    if (!in_array($esquema, ['http', 'https'], true) || $host === '') {
        throw new InvalidArgumentException('A URL do vídeo deve usar HTTP ou HTTPS.');
    }

    $hostNormalizado = preg_replace('/^(?:www\.|m\.)/', '', $host);
    $tipo = match (true) {
        $hostNormalizado === 'youtu.be', str_ends_with($hostNormalizado, '.youtube.com'), $hostNormalizado === 'youtube.com' => 'youtube',
        $hostNormalizado === 'instagram.com', str_ends_with($hostNormalizado, '.instagram.com') => 'instagram',
        $hostNormalizado === 'tiktok.com', str_ends_with($hostNormalizado, '.tiktok.com') => 'tiktok',
        $hostNormalizado === 'drive.google.com' => 'google_drive',
        (bool) preg_match('/\.(?:mp4|webm|ogg)$/i', (string) ($partes['path'] ?? '')) => 'direto',
        default => 'link',
    };

    return ['titulo' => $titulo, 'url' => $url, 'tipo' => $tipo];
}

function obterEmbedYoutube(string $url): ?string
{
    $partes = parse_url($url);
    $host = strtolower((string) ($partes['host'] ?? ''));
    $host = preg_replace('/^(?:www\.|m\.)/', '', $host);
    $caminho = trim((string) ($partes['path'] ?? ''), '/');
    $videoId = null;

    if ($host === 'youtu.be') {
        $videoId = explode('/', $caminho)[0] ?? null;
    } elseif ($host === 'youtube.com' || str_ends_with($host, '.youtube.com')) {
        if ($caminho === 'watch') {
            parse_str((string) ($partes['query'] ?? ''), $parametros);
            $videoId = $parametros['v'] ?? null;
        } elseif (preg_match('#^(?:embed|shorts)/([^/]+)#', $caminho, $resultado)) {
            $videoId = $resultado[1];
        }
    }

    if (!is_string($videoId) || !preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
        return null;
    }

    return 'https://www.youtube-nocookie.com/embed/' . $videoId;
}

function definirMensagemFlash(string $tipo, string $mensagem): void
{
    $_SESSION['mensagem_flash'] = [
        'tipo' => $tipo === 'sucesso' ? 'sucesso' : 'erro',
        'mensagem' => $mensagem,
    ];
}

function consumirMensagemFlash(): ?array
{
    $mensagem = $_SESSION['mensagem_flash'] ?? null;
    unset($_SESSION['mensagem_flash']);

    return is_array($mensagem) ? $mensagem : null;
}

function listarImoveisPublicos(PDO $pdo, array $filtros = []): array
{
    $condicoes = ["status IN ('disponivel', 'reservado')"];
    $parametros = [];

    $busca = trim((string) ($filtros['busca'] ?? ''));
    if ($busca !== '') {
        $condicoes[] = '(titulo LIKE :busca_titulo OR endereco LIKE :busca_endereco OR regiao LIKE :busca_regiao)';
        $termo = '%' . $busca . '%';
        $parametros['busca_titulo'] = $termo;
        $parametros['busca_endereco'] = $termo;
        $parametros['busca_regiao'] = $termo;
    }

    foreach (['regiao', 'faculdade_proxima', 'tipo'] as $campo) {
        $valor = trim((string) ($filtros[$campo] ?? ''));
        if ($valor !== '') {
            $condicoes[] = $campo . ' = :' . $campo;
            $parametros[$campo] = $valor;
        }
    }

    $status = (string) ($filtros['status'] ?? '');
    if (in_array($status, ['disponivel', 'reservado'], true)) {
        $condicoes[] = 'status = :status_filtro';
        $parametros['status_filtro'] = $status;
    }

    $quartos = filter_var($filtros['quartos'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($quartos !== false && $quartos !== null) {
        $condicoes[] = 'quartos >= :quartos';
        $parametros['quartos'] = $quartos;
    }

    $precoMinimo = $filtros['preco_min'] ?? null;
    $precoMaximo = $filtros['preco_max'] ?? null;
    $faixas = [
        '0-300' => [null, 300],
        '300-500' => [300, 500],
        '500-800' => [500, 800],
        '800+' => [800, null],
    ];
    $faixa = (string) ($filtros['faixa_preco'] ?? '');
    if (($precoMinimo === null || $precoMinimo === '') && ($precoMaximo === null || $precoMaximo === '') && isset($faixas[$faixa])) {
        [$precoMinimo, $precoMaximo] = $faixas[$faixa];
    }
    if ($precoMinimo !== null && $precoMinimo !== '' && is_numeric($precoMinimo) && (float) $precoMinimo >= 0) {
        $condicoes[] = 'preco >= :preco_min';
        $parametros['preco_min'] = (float) $precoMinimo;
    }
    if ($precoMaximo !== null && $precoMaximo !== '' && is_numeric($precoMaximo) && (float) $precoMaximo >= 0) {
        $condicoes[] = 'preco <= :preco_max';
        $parametros['preco_max'] = (float) $precoMaximo;
    }

    foreach (['area_min' => '>=', 'area_max' => '<='] as $campo => $operador) {
        $valor = $filtros[$campo] ?? null;
        if ($valor !== null && $valor !== '' && is_numeric($valor) && (float) $valor >= 0) {
            $parametro = str_replace('_', '', $campo);
            $condicoes[] = 'area ' . $operador . ' :' . $parametro;
            $parametros[$parametro] = (float) $valor;
        }
    }

    $ordenacoes = [
        'preco_asc' => 'preco ASC, criado_em DESC',
        'preco_desc' => 'preco DESC, criado_em DESC',
        'area_desc' => 'area DESC, criado_em DESC',
        'recentes' => 'criado_em DESC, id DESC',
    ];
    $ordem = $ordenacoes[$filtros['ordem'] ?? ''] ?? 'destaque DESC, criado_em DESC, id DESC';

    $sql = 'SELECT id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                   endereco, area, quartos, banheiros, vagas, status, destaque, mobiliado,
                   descricao_curta, descricao_completa, imagem_principal, latitude, longitude, criado_em
            FROM imoveis
            WHERE ' . implode(' AND ', $condicoes) . '
            ORDER BY ' . $ordem;

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);

    return $consulta->fetchAll();
}

function obterOpcoesCatalogo(PDO $pdo): array
{
    $opcoes = [];
    foreach (['regiao', 'faculdade_proxima', 'tipo'] as $campo) {
        $consulta = $pdo->query(
            'SELECT DISTINCT ' . $campo . ' FROM imoveis
             WHERE status IN (\'disponivel\', \'reservado\') AND ' . $campo . " <> ''
             ORDER BY " . $campo
        );
        $opcoes[$campo] = $consulta->fetchAll(PDO::FETCH_COLUMN);
    }

    return $opcoes;
}

function listarDestaquesPublicos(PDO $pdo, int $limite = 3): array
{
    $limite = max(1, min($limite, 12));
    $destaques = $pdo->query(
        "SELECT id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                endereco, area, quartos, banheiros, vagas, status, destaque, imagem_principal
         FROM imoveis
         WHERE status = 'disponivel' AND destaque = 1
         ORDER BY criado_em DESC, id DESC
         LIMIT " . $limite
    )->fetchAll();

    if ($destaques) {
        return $destaques;
    }

    return $pdo->query(
        "SELECT id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                endereco, area, quartos, banheiros, vagas, status, destaque, imagem_principal
         FROM imoveis
         WHERE status = 'disponivel'
         ORDER BY criado_em DESC, id DESC
         LIMIT " . $limite
    )->fetchAll();
}

function obterImovelPublico(PDO $pdo, int $id): ?array
{
    $consulta = $pdo->prepare(
        "SELECT * FROM imoveis WHERE id = :id AND status IN ('disponivel', 'reservado') LIMIT 1"
    );
    $consulta->execute(['id' => $id]);
    $imovel = $consulta->fetch();

    return $imovel ?: null;
}

function rotuloStatusImovel(string $status): string
{
    return match ($status) {
        'disponivel' => function_exists('t') ? t('catalog.available_status') : 'Disponível',
        'reservado' => function_exists('t') ? t('catalog.reserved_status') : 'Reservado',
        'alugado' => 'Alugado',
        'inativo' => 'Inativo',
        default => ucfirst($status),
    };
}

function renderizarCardImovel(array $imovel): string
{
    $id = (int) $imovel['id'];
    $titulo = e($imovel['titulo']);
    $tipo = e($imovel['tipo']);
    $regiao = e($imovel['regiao']);
    $faculdade = e($imovel['faculdade_proxima']);
    $imagem = e($imovel['imagem_principal'] ?: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=900&q=80');
    $preco = e(formatarPreco($imovel['preco'], $imovel['moeda']));
    $finalidade = strtolower((string) $imovel['finalidade']) === 'venda'
        ? (function_exists('t') ? t('property.sale') : 'venda')
        : (function_exists('t') ? t('property.rent') : 'aluguel');
    $status = e(rotuloStatusImovel((string) $imovel['status']));
    $classeStatus = $imovel['status'] === 'reservado' ? 'badge-gold' : 'badge-green';
    $mensagemWhatsapp = rawurlencode((function_exists('idiomaAtual') && idiomaAtual() === 'es' ? 'Hola, me interesa el inmueble: ' : 'Olá, tenho interesse no imóvel: ') . $imovel['titulo']);
    $urlDetalhe = function_exists('urlComIdioma') ? urlComIdioma('imovel.php', ['id' => $id]) : 'imovel.php?id=' . $id;
    $favoritar = function_exists('t') ? t('property.favorite') : 'Favoritar';
    $quartos = function_exists('t') ? t('property.beds_short') : 'Qtos';
    $banheiros = function_exists('t') ? t('property.baths_short') : 'Bans';
    $vagas = function_exists('t') ? t('property.parking_short') : 'Vag';
    $detalhes = function_exists('t') ? t('common.details') : 'Ver detalhes';
    $descricao = trim((string) ($imovel['descricao_curta'] ?? ''));
    $whatsapp = function_exists('t') ? t('common.whatsapp') : 'WhatsApp';

    return '<article class="prop-card">'
        . '<div class="prop-card-img">'
        . '<img src="' . $imagem . '" alt="' . $titulo . '" loading="lazy" onerror="this.src=\'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=900&q=80\'">'
        . '<div class="prop-card-badges"><span class="badge badge-navy">' . $tipo . '</span><span class="badge ' . $classeStatus . '">' . $status . '</span></div>'
        . '<button class="prop-card-wish" type="button" onclick="toggleWish(this)" aria-label="' . e($favoritar) . '"><i class="fa-regular fa-heart"></i></button>'
        . '</div><div class="prop-card-body">'
        . '<div class="prop-card-price">' . $preco . '<span> / ' . $finalidade . '</span></div>'
        . '<div class="prop-card-title">' . $titulo . '</div>'
        . '<div class="prop-card-loc"><i class="fa-solid fa-location-dot"></i>' . $regiao . '</div>'
        . '<div class="prop-card-loc"><i class="fa-solid fa-graduation-cap"></i>' . $faculdade . '</div>'
        . ($descricao !== '' ? '<p class="prop-card-description">' . e($descricao) . '</p>' : '')
        . '<div class="prop-card-specs">'
        . '<div class="prop-spec"><i class="fa-solid fa-bed"></i>' . (int) $imovel['quartos'] . ' ' . e($quartos) . '</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-shower"></i>' . (int) $imovel['banheiros'] . ' ' . e($banheiros) . '</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-car"></i>' . (int) $imovel['vagas'] . ' ' . e($vagas) . '</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-ruler-combined"></i>' . e(number_format((float) $imovel['area'], 0, ',', '.')) . 'm²</div>'
        . '</div><div class="prop-card-footer">'
        . '<a class="btn-details" href="' . e($urlDetalhe) . '">' . e($detalhes) . '</a>'
        . '<a class="btn-wa-small" href="https://wa.me/5581981547659?text=' . $mensagemWhatsapp . '" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i><span class="btn-wa-label">' . e($whatsapp) . '</span></a>'
        . '</div></div></article>';
}
