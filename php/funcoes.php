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
        'disponivel' => 'Disponível',
        'reservado' => 'Reservado',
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
    $finalidade = strtolower((string) $imovel['finalidade']) === 'venda' ? 'venda' : 'aluguel';
    $status = e(rotuloStatusImovel((string) $imovel['status']));
    $classeStatus = $imovel['status'] === 'reservado' ? 'badge-gold' : 'badge-green';
    $mensagemWhatsapp = rawurlencode('Olá, tenho interesse no imóvel: ' . $imovel['titulo']);

    return '<article class="prop-card">'
        . '<div class="prop-card-img">'
        . '<img src="' . $imagem . '" alt="' . $titulo . '" loading="lazy" onerror="this.src=\'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=900&q=80\'">'
        . '<div class="prop-card-badges"><span class="badge badge-navy">' . $tipo . '</span><span class="badge ' . $classeStatus . '">' . $status . '</span></div>'
        . '<button class="prop-card-wish" type="button" onclick="toggleWish(this)" aria-label="Favoritar"><i class="fa-regular fa-heart"></i></button>'
        . '</div><div class="prop-card-body">'
        . '<div class="prop-card-price">' . $preco . '<span> / ' . $finalidade . '</span></div>'
        . '<div class="prop-card-title">' . $titulo . '</div>'
        . '<div class="prop-card-loc"><i class="fa-solid fa-location-dot"></i>' . $regiao . '</div>'
        . '<div class="prop-card-loc"><i class="fa-solid fa-graduation-cap"></i>' . $faculdade . '</div>'
        . '<div class="prop-card-specs">'
        . '<div class="prop-spec"><i class="fa-solid fa-bed"></i>' . (int) $imovel['quartos'] . ' Qtos</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-shower"></i>' . (int) $imovel['banheiros'] . ' Bans</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-car"></i>' . (int) $imovel['vagas'] . ' Vag</div>'
        . '<div class="prop-spec"><i class="fa-solid fa-ruler-combined"></i>' . e(number_format((float) $imovel['area'], 0, ',', '.')) . 'm²</div>'
        . '</div><div class="prop-card-footer">'
        . '<a class="btn-details" href="imovel.php?id=' . $id . '">Ver detalhes</a>'
        . '<a class="btn-wa-small" href="https://wa.me/595215550100?text=' . $mensagemWhatsapp . '" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>'
        . '</div></div></article>';
}
