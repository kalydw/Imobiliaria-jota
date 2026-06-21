<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';

$adminLogado = estaLogado();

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
$urlCanonica = urlSeoPublica('imoveis');
$imagemSocial = urlAbsolutaSite('assets/images/logo-dark.png');
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<meta name="description" content="<?= e(t('catalog.description')) ?>">
<meta name="robots" content="index, follow">
<meta property="og:title" content="<?= e(t('catalog.title')) ?>">
<meta property="og:description" content="<?= e(t('catalog.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="JOTA Imóveis - apartamentos em Ciudad del Este">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e(t('catalog.title')) ?>">
<meta name="twitter:description" content="<?= e(t('catalog.description')) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<title><?= e(t('catalog.title')) ?></title>
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('imoveis', 'pt')) ?>"><link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('imoveis', 'es')) ?>"><link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('imoveis', 'pt')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="catalog">
<div class="toast" id="toast"><i class="fa-solid fa-check-circle"></i><span id="toast-msg">Mensagem enviada com sucesso!</span></div>
<a class="floating-instagram" href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Jota Imóveis"><i class="fa-brands fa-instagram"></i></a>
<a class="floating-wa" href="https://wa.me/5581981547659?text=Olá,%20gostaria%20de%20encontrar%20um%20apartamento%20em%20Ciudad%20del%20Este!" target="_blank" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<header id="header">
  <div class="container"><div class="header-inner">
    <a href="<?= e(urlComIdioma('index.php')) ?>" class="logo"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a>
    <nav class="nav-links">
      <a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="active"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="links.php"><?= e(t('nav.links')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a>
    </nav>
    <div class="language-switcher" aria-label="Idioma"><a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>">PT</a><span>|</span><a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>">ES</a></div>
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="<?= e(t('theme.activate_dark')) ?>" aria-pressed="false"><i class="fa-solid fa-moon"></i><span><?= e(t('theme.dark')) ?></span></button>
    <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu"><span></span><span></span><span></span></button>
  </div></div>
  <nav class="mobile-menu" id="mobile-menu"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="links.php"><?= e(t('nav.links')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></nav>
</header>

<main id="page-catalog" style="padding-top:72px">
  <section class="section">
    <div class="container container-wide">
      <div class="catalog-mobile-tools">
        <form class="catalog-mobile-search" method="get" action="catalogo.php">
          <input type="hidden" name="lang" value="<?= e(idiomaAtual()) ?>">
          <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          <label class="sr-only" for="mobile-busca"><?= e(t('catalog.search')) ?></label>
          <input type="search" id="mobile-busca" name="busca" value="<?= e($filtros['busca']) ?>" placeholder="<?= e(t('catalog.search_placeholder')) ?>">
          <button type="submit" aria-label="<?= e(t('catalog.search')) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </form>
        <div class="catalog-mobile-actions">
          <a href="#catalog-map"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i><span><?= e(t('catalog.mobile_map')) ?></span></a>
          <a href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span><?= e(t('catalog.mobile_service')) ?></span></a>
          <button type="button" class="catalog-filters-toggle" aria-expanded="false" aria-controls="catalog-filters-panel" data-closed-label="<?= e(t('catalog.mobile_filters')) ?>" data-open-label="<?= e(t('catalog.close_filters')) ?>">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i>
            <span data-filters-toggle-label><?= e(t('catalog.mobile_filters')) ?></span>
            <i class="fa-solid fa-chevron-down catalog-filters-toggle-arrow" aria-hidden="true"></i>
          </button>
        </div>
        <nav class="catalog-mobile-chips" aria-label="<?= e(t('catalog.quick_filters')) ?>">
          <a href="<?= e(urlComIdioma('catalogo.php', ['quartos' => '1'])) ?>" class="<?= $filtros['quartos'] === '1' ? 'active' : '' ?>">1 <?= e(t('catalog.bedroom_singular')) ?></a>
          <a href="<?= e(urlComIdioma('catalogo.php', ['quartos' => '2'])) ?>" class="<?= $filtros['quartos'] === '2' ? 'active' : '' ?>">2 <?= e(t('catalog.bedroom_plural')) ?></a>
          <a href="<?= e(urlComIdioma('catalogo.php', ['quartos' => '3'])) ?>" class="<?= $filtros['quartos'] === '3' ? 'active' : '' ?>">3 <?= e(t('catalog.bedroom_plural')) ?></a>
          <a href="<?= e(urlComIdioma('catalogo.php', ['faculdade_proxima' => 'UCP'])) ?>" class="<?= $filtros['faculdade_proxima'] === 'UCP' ? 'active' : '' ?>"><?= e(t('catalog.near_ucp')) ?></a>
          <a href="<?= e(urlComIdioma('catalogo.php', ['status' => 'disponivel'])) ?>" class="<?= $filtros['status'] === 'disponivel' ? 'active' : '' ?>"><?= e(t('catalog.available_status')) ?></a>
        </nav>
      </div>
      <div class="catalog-hero-panel">
        <div class="catalog-hero-copy">
          <div class="section-tag"><?= e(t('catalog.tag')) ?></div>
          <h1 class="section-title"><?= e(t('catalog.hero_title')) ?></h1>
          <p class="section-sub"><?= e(t('catalog.hero_text')) ?></p>
          <div class="catalog-hero-points"><span><i class="fa-solid fa-circle-check"></i> <?= e(t('catalog.organized')) ?></span><span><i class="fa-solid fa-images"></i> <?= e(t('catalog.photos')) ?></span><span><i class="fa-solid fa-filter"></i> <?= e(t('catalog.filters_complete')) ?></span></div>
        </div>
        <aside class="catalog-hero-help"><div class="catalog-hero-help-icon"><i class="fa-brands fa-whatsapp"></i></div><div><span><?= e(t('catalog.direct')) ?></span><p><?= e(t('catalog.start_help')) ?></p></div><a href="https://wa.me/5581981547659" class="btn btn-outline-white" target="_blank"><?= e(t('common.whatsapp')) ?></a></aside>
      </div>

      <div class="catalog-layout">
        <aside class="filters-panel" id="catalog-filters-panel">
          <div class="catalog-filter-heading"><i class="fa-solid fa-sliders"></i><div><h2><?= e(t('catalog.filter_title')) ?></h2><p><?= e(t('catalog.filter_text')) ?></p></div></div>
          <form method="get" action="catalogo.php"><input type="hidden" name="lang" value="<?= e(idiomaAtual()) ?>">
            <div class="filter-group"><label class="filter-label" for="busca"><?= e(t('catalog.search')) ?></label><input type="text" id="busca" name="busca" value="<?= e($filtros['busca']) ?>" placeholder="<?= e(t('catalog.search_placeholder')) ?>"></div>
            <div class="filter-group"><label class="filter-label" for="regiao"><?= e(t('catalog.region')) ?></label><select id="regiao" name="regiao"><option value=""><?= e(t('catalog.all')) ?></option><?php foreach ($opcoes['regiao'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['regiao'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="faculdade_proxima"><?= e(t('catalog.college')) ?></label><select id="faculdade_proxima" name="faculdade_proxima"><option value=""><?= e(t('catalog.all_colleges')) ?></option><?php foreach ($opcoes['faculdade_proxima'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['faculdade_proxima'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="tipo"><?= e(t('catalog.type')) ?></label><select id="tipo" name="tipo"><option value=""><?= e(t('catalog.all_m')) ?></option><?php foreach ($opcoes['tipo'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtros['tipo'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="quartos"><?= e(t('catalog.bedrooms')) ?></label><select id="quartos" name="quartos"><option value=""><?= e(t('catalog.all_m')) ?></option><?php foreach ([1,2,3,4] as $quantidade): ?><option value="<?= $quantidade ?>" <?= $filtros['quartos'] === (string) $quantidade ? 'selected' : '' ?>><?= $quantidade ?>+</option><?php endforeach; ?></select></div>
            <div class="filter-group"><label class="filter-label" for="status"><?= e(t('catalog.status')) ?></label><select id="status" name="status"><option value=""><?= e(t('catalog.public_status')) ?></option><option value="disponivel" <?= $filtros['status'] === 'disponivel' ? 'selected' : '' ?>><?= e(t('catalog.available_status')) ?></option><option value="reservado" <?= $filtros['status'] === 'reservado' ? 'selected' : '' ?>><?= e(t('catalog.reserved_status')) ?></option></select></div>
            <div class="filter-group"><label class="filter-label" for="faixa_preco"><?= e(t('catalog.quick_price')) ?></label><select id="faixa_preco" name="faixa_preco"><option value=""><?= e(t('catalog.any_price')) ?></option><option value="0-300" <?= $filtros['faixa_preco'] === '0-300' ? 'selected' : '' ?>><?= e(t('catalog.up_to')) ?></option><option value="300-500" <?= $filtros['faixa_preco'] === '300-500' ? 'selected' : '' ?>>USD 300 a 500</option><option value="500-800" <?= $filtros['faixa_preco'] === '500-800' ? 'selected' : '' ?>>USD 500 a 800</option><option value="800+" <?= $filtros['faixa_preco'] === '800+' ? 'selected' : '' ?>><?= e(t('catalog.above')) ?></option></select></div>
            <div class="filter-group"><label class="filter-label"><?= e(t('catalog.price')) ?></label><div class="filter-range"><input type="number" name="preco_min" min="0" step="0.01" value="<?= e($filtros['preco_min']) ?>" placeholder="<?= e(t('catalog.minimum')) ?>"><input type="number" name="preco_max" min="0" step="0.01" value="<?= e($filtros['preco_max']) ?>" placeholder="<?= e(t('catalog.maximum')) ?>"></div></div>
            <div class="filter-group"><label class="filter-label"><?= e(t('catalog.area')) ?></label><div class="filter-range"><input type="number" name="area_min" min="0" value="<?= e($filtros['area_min']) ?>" placeholder="<?= e(t('catalog.minimum')) ?>"><input type="number" name="area_max" min="0" value="<?= e($filtros['area_max']) ?>" placeholder="<?= e(t('catalog.maximum')) ?>"></div></div>
            <button type="submit" class="btn-filter-apply"><i class="fa-solid fa-sliders"></i> <?= e(t('catalog.apply')) ?></button>
            <a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn-filter-clear" style="display:block;text-align:center"><?= e(t('catalog.clear')) ?></a>
          </form>
          <div class="catalog-sidebar-support">
            <article><i class="fa-solid fa-lightbulb"></i><div><strong><?= e(t('catalog.tip')) ?></strong><p><?= e(t('catalog.tip_text')) ?></p></div></article>
            <article><i class="fa-brands fa-whatsapp"></i><div><strong><?= e(t('catalog.need_help')) ?></strong><p><?= e(t('catalog.help_text')) ?></p><a href="https://wa.me/5581981547659" target="_blank"><?= e(t('catalog.start_talk')) ?> <i class="fa-solid fa-arrow-right"></i></a></div></article>
          </div>
        </aside>

        <div class="catalog-results">
          <form method="get" action="catalogo.php" class="catalog-sort-bar"><input type="hidden" name="lang" value="<?= e(idiomaAtual()) ?>">
            <?php foreach ($filtros as $nome => $valor): if ($nome === 'ordem' || $valor === '') continue; ?><input type="hidden" name="<?= e($nome) ?>" value="<?= e($valor) ?>"><?php endforeach; ?>
            <span id="results-count"><?= count($imoveis) ?> <?= e(t('catalog.results')) ?></span>
            <select name="ordem" onchange="this.form.submit()"><option value=""><?= e(t('catalog.sort')) ?></option><option value="recentes" <?= $filtros['ordem'] === 'recentes' ? 'selected' : '' ?>><?= e(t('catalog.recent')) ?></option><option value="preco_asc" <?= $filtros['ordem'] === 'preco_asc' ? 'selected' : '' ?>><?= e(t('catalog.low_price')) ?></option><option value="preco_desc" <?= $filtros['ordem'] === 'preco_desc' ? 'selected' : '' ?>><?= e(t('catalog.high_price')) ?></option><option value="area_desc" <?= $filtros['ordem'] === 'area_desc' ? 'selected' : '' ?>><?= e(t('catalog.large_area')) ?></option></select>
          </form>

          <?php if ($erroCatalogo): ?>
            <div class="catalog-empty"><i class="fa-solid fa-circle-exclamation"></i><p><?= e(t('catalog.load_error')) ?></p><a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.contact_team')) ?></a></div>
          <?php elseif (!$imoveis): ?>
            <div class="catalog-empty"><i class="fa-solid fa-magnifying-glass"></i><p><?= e(t('catalog.empty')) ?></p><div class="property-empty-actions"><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-outline"><?= e(t('catalog.clear')) ?></a><a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= e(t('catalog.ask_help')) ?></a></div></div>
          <?php else: ?>
            <div class="properties-grid" id="catalog-grid-db">
              <?php foreach ($imoveis as $imovel) echo renderizarCardImovel($imovel); ?>
              <?php if (count($imoveis) < 3): ?>
                <aside class="property-support-card"><i class="fa-brands fa-whatsapp"></i><span><?= e(t('catalog.need_help')) ?></span><h3><?= e(t('catalog.tell_us')) ?></h3><p><?= e(t('catalog.guidance')) ?></p><a href="https://wa.me/5581981547659" class="btn btn-outline-white" target="_blank"><?= e(t('common.whatsapp')) ?></a></aside>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="catalog-bottom-cta"><div class="catalog-bottom-icon"><i class="fa-solid fa-house-circle-question"></i></div><div><span><?= e(t('catalog.not_found')) ?></span><p><?= e(t('catalog.not_found_text')) ?></p></div><a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.whatsapp')) ?></a></div>
    </div>
  </section>

  <section class="map-section" id="catalog-map"><div class="container container-wide"><div class="section-tag"><?= e(t('catalog.location')) ?></div><h2 class="section-title" style="margin-bottom:24px"><?= e(t('catalog.map')) ?></h2><div id="map"></div></div></section>
</main>

<footer id="site-footer">
  <div class="container"><div class="footer-grid">
    <div class="footer-brand"><a class="logo" href="<?= e(urlComIdioma('index.php')) ?>"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a><p><?= idiomaAtual() === 'es' ? 'Alquiler de apartamentos en Ciudad del Este para estudiantes y quienes buscan practicidad.' : 'Aluguel de apartamentos em Ciudad del Este para estudantes e quem busca praticidade.' ?></p><div class="footer-social"><a href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div></div>
    <div class="footer-col"><h4><?= e(t('common.navigation')) ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>">Catálogo de Apartamentos</a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></div></div>
    <div class="footer-col"><h4><?= idiomaAtual() === 'es' ? 'Zonas y perfiles' : 'Regiões e Perfil' ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= idiomaAtual() === 'es' ? 'Apartamentos para estudiantes' : 'Apartamentos para estudantes' ?></a><a href="<?= e(urlComIdioma('catalogo.php', ['faculdade_proxima' => 'UCP'])) ?>"><?= idiomaAtual() === 'es' ? 'Cerca de la UCP' : 'Próximos à UCP' ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= idiomaAtual() === 'es' ? 'Zonas atendidas' : 'Regiões atendidas' ?></a></div></div>
    <div class="footer-col"><h4><?= e(t('nav.contact')) ?></h4><div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>81 981547659</span></div><div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><span>81 981547659</span></div><div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div></div>
  </div></div>
  <div style="border-top:1px solid rgba(255,255,255,0.08)"><div class="container"><div class="footer-bottom"><p><?= e(t('common.rights')) ?></p><a href="<?= $adminLogado ? 'admin.php' : 'login.php' ?>" class="footer-owner-access"><?= e($adminLogado ? t('common.panel') : t('common.owner')) ?></a></div></div></div>
</footer>

<div class="developer-credit-bar"><span class="developer-credit">Desenvolvido por <a href="https://kalyd-dev.vercel.app/" target="_blank" rel="noopener noreferrer">Kalyd.dev</a></span></div>
<script>window.catalogMapProperties = <?= json_encode($imoveisMapa, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
