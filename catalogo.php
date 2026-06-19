<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';

$filtros = [
    'busca' => trim((string) ($_GET['busca'] ?? '')),
    'regiao' => trim((string) ($_GET['regiao'] ?? '')),
    'faculdade_proxima' => trim((string) ($_GET['faculdade_proxima'] ?? '')),
    'tipo' => trim((string) ($_GET['tipo'] ?? '')),
    'quartos' => (string) ($_GET['quartos'] ?? ''),
    'preco_min' => (string) ($_GET['preco_min'] ?? ''),
    'preco_max' => (string) ($_GET['preco_max'] ?? ''),
    'area_min' => (string) ($_GET['area_min'] ?? ''),
    'area_max' => (string) ($_GET['area_max'] ?? ''),
    'status' => (string) ($_GET['status'] ?? ''),
    'faixa_preco' => (string) ($_GET['faixa_preco'] ?? ''),
    'ordem' => (string) ($_GET['ordem'] ?? ''),
];

$imoveis = [];
$opcoes = ['regiao' => [], 'faculdade_proxima' => [], 'tipo' => []];
$erroCatalogo = false;
try {
    $pdo = conectarBanco();
    $imoveis = listarImoveisPublicos($pdo, $filtros);
    $opcoes = obterOpcoesCatalogo($pdo);
} catch (Throwable $erro) {
    error_log('Erro ao carregar catálogo público: ' . $erro->getMessage());
    $erroCatalogo = true;
}

$imoveisMapa = array_map(static fn (array $imovel): array => [
    'id' => (int) $imovel['id'],
    'titulo' => $imovel['titulo'],
    'regiao' => $imovel['regiao'],
    'preco' => (float) $imovel['preco'],
    'moeda' => $imovel['moeda'],
    'latitude' => $imovel['latitude'] !== null ? (float) $imovel['latitude'] : null,
    'longitude' => $imovel['longitude'] !== null ? (float) $imovel['longitude'] : null,
], $imoveis);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Apartamentos reais para alugar em Ciudad del Este, próximos às principais faculdades e regiões.">
<title>Catálogo de Apartamentos | Jota Imóveis</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body data-page="catalog">
<div class="toast" id="toast"><i class="fa-solid fa-check-circle"></i><span id="toast-msg">Mensagem enviada com sucesso!</span></div>
<a class="floating-wa" href="https://wa.me/595215550100?text=Olá,%20gostaria%20de%20encontrar%20um%20apartamento%20em%20Ciudad%20del%20Este!" target="_blank" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<header id="header">
  <div class="container"><div class="header-inner">
    <a href="index.php" class="logo"><div class="logo-icon">J</div><div class="logo-text">Jota <span>Imóveis</span></div></a>
    <nav class="nav-links">
      <a href="index.php">Início</a><a href="catalogo.php" class="active">Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a>
    </nav>
    <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu"><span></span><span></span><span></span></button>
  </div></div>
  <nav class="mobile-menu" id="mobile-menu"><a href="index.php">Início</a><a href="catalogo.php">Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a></nav>
</header>

<main id="page-catalog" style="padding-top:72px">
  <section class="section">
    <div class="container">
      <div class="section-tag">Catálogo</div>
      <h1 class="section-title">Apartamentos para Aluguel</h1>
      <p class="section-sub" style="margin-bottom:40px">Explore imóveis cadastrados pela Jota Imóveis em Ciudad del Este.</p>

      <div class="catalog-layout">
        <aside class="filters-panel">
          <h2 style="font-family:var(--font-display);font-size:18px;color:var(--navy);margin-bottom:20px">Filtrar Apartamentos</h2>
          <form method="get" action="catalogo.php">
            <div class="filter-group"><label class="filter-label" for="busca">Buscar</label><input type="text" id="busca" name="busca" value="<?= e($filtros['busca']) ?>" placeholder="Título, endereço ou região..."></div>
            <div class="filter-group"><label class="filter-label" for="regiao">Bairro / Região</label><select id="regiao" name="regiao"><option value="">Todas</option><?php foreach ($opcoes['regiao'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['regiao'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="faculdade_proxima">Faculdade próxima</label><select id="faculdade_proxima" name="faculdade_proxima"><option value="">Todas as faculdades</option><?php foreach ($opcoes['faculdade_proxima'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['faculdade_proxima'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="tipo">Tipo</label><select id="tipo" name="tipo"><option value="">Todos</option><?php foreach ($opcoes['tipo'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['tipo'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="quartos">Quartos</label><select id="quartos" name="quartos"><option value="">Todos</option><?php foreach ([1,2,3,4] as $quantidade): ?><option value="<?= $quantidade ?>" <?= $filtros['quartos'] === (string) $quantidade ? 'selected' : '' ?>><?= $quantidade ?>+</option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="status">Status</label><select id="status" name="status"><option value="">Disponíveis e reservados</option><option value="disponivel" <?= $filtros['status'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option><option value="reservado" <?= $filtros['status'] === 'reservado' ? 'selected' : '' ?>>Reservado</option></select></div>
            <div class="filter-group"><label class="filter-label" for="faixa_preco">Faixa rápida</label><select id="faixa_preco" name="faixa_preco"><option value="">Qualquer preço</option><option value="0-300" <?= $filtros['faixa_preco'] === '0-300' ? 'selected' : '' ?>>Até USD 300</option><option value="300-500" <?= $filtros['faixa_preco'] === '300-500' ? 'selected' : '' ?>>USD 300 a 500</option><option value="500-800" <?= $filtros['faixa_preco'] === '500-800' ? 'selected' : '' ?>>USD 500 a 800</option><option value="800+" <?= $filtros['faixa_preco'] === '800+' ? 'selected' : '' ?>>Acima de USD 800</option></select></div>
            <div class="filter-group"><label class="filter-label">Preço</label><div class="filter-range"><input type="number" name="preco_min" min="0" step="0.01" value="<?= e($filtros['preco_min']) ?>" placeholder="Mínimo"><input type="number" name="preco_max" min="0" step="0.01" value="<?= e($filtros['preco_max']) ?>" placeholder="Máximo"></div></div>
            <div class="filter-group"><label class="filter-label">Área (m²)</label><div class="filter-range"><input type="number" name="area_min" min="0" value="<?= e($filtros['area_min']) ?>" placeholder="Mínima"><input type="number" name="area_max" min="0" value="<?= e($filtros['area_max']) ?>" placeholder="Máxima"></div></div>
            <button type="submit" class="btn-filter-apply"><i class="fa-solid fa-sliders"></i> Aplicar filtros</button>
            <a href="catalogo.php" class="btn-filter-clear" style="display:block;text-align:center">Limpar filtros</a>
          </form>
        </aside>

        <div class="catalog-results">
          <form method="get" action="catalogo.php" class="catalog-sort-bar">
            <?php foreach ($filtros as $nome => $valor): if ($nome === 'ordem' || $valor === '') continue; ?><input type="hidden" name="<?= e($nome) ?>" value="<?= e($valor) ?>"><?php endforeach; ?>
            <span id="results-count"><?= count($imoveis) ?> imóvel(is) encontrado(s)</span>
            <select name="ordem" onchange="this.form.submit()"><option value="">Ordenar por: Relevância</option><option value="recentes" <?= $filtros['ordem'] === 'recentes' ? 'selected' : '' ?>>Mais recentes</option><option value="preco_asc" <?= $filtros['ordem'] === 'preco_asc' ? 'selected' : '' ?>>Menor preço</option><option value="preco_desc" <?= $filtros['ordem'] === 'preco_desc' ? 'selected' : '' ?>>Maior preço</option><option value="area_desc" <?= $filtros['ordem'] === 'area_desc' ? 'selected' : '' ?>>Maior área</option></select>
          </form>

          <?php if ($erroCatalogo): ?>
            <div class="catalog-empty"><i class="fa-solid fa-circle-exclamation"></i><p>Não foi possível carregar os imóveis agora.</p></div>
          <?php elseif (!$imoveis): ?>
            <div class="catalog-empty"><i class="fa-solid fa-magnifying-glass"></i><p>Nenhum imóvel encontrado com os filtros selecionados.</p><a href="catalogo.php" class="btn btn-outline">Limpar filtros</a></div>
          <?php else: ?>
            <div class="properties-grid" id="catalog-grid-db"><?php foreach ($imoveis as $imovel) echo renderizarCardImovel($imovel); ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="map-section"><div class="container"><div class="section-tag">Localização</div><h2 class="section-title" style="margin-bottom:24px">Mapa de Apartamentos</h2><div id="map"></div></div></section>
</main>

<footer id="site-footer">
  <div class="container"><div class="footer-grid">
    <div class="footer-brand"><a class="logo" href="index.php"><div class="logo-icon">J</div><div class="logo-text">Jota <span>Imóveis</span></div></a><p>Aluguel de apartamentos em Ciudad del Este para estudantes e quem busca praticidade.</p></div>
    <div class="footer-col"><h4>Navegação</h4><div class="footer-links"><a href="index.php">Início</a><a href="catalogo.php">Catálogo de Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a></div></div>
    <div class="footer-col"><h4>Regiões e Perfil</h4><div class="footer-links"><a href="catalogo.php">Apartamentos para estudantes</a><a href="catalogo.php?faculdade_proxima=UCP">Próximos à UCP</a><a href="regioes.php">Regiões atendidas</a></div></div>
    <div class="footer-col"><h4>Contato</h4><div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>(021) 555-0100</span></div><div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><span>+595 21 555-0100</span></div><div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div></div>
  </div></div>
  <div style="border-top:1px solid rgba(255,255,255,0.08)"><div class="container"><div class="footer-bottom"><p>© 2026 Jota Imóveis. Todos os direitos reservados.</p></div></div></div>
</footer>

<script>window.catalogMapProperties = <?= json_encode($imoveisMapa, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="script.js"></script>
</body>
</html>
