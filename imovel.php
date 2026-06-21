<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';

$adminLogado = estaLogado();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$imovel = null;
$fotos = [];
$videos = [];
$codigoCurto = null;
$erroDetalhe = false;

if ($id) {
    try {
        $pdo = conectarBanco();
        $imovel = obterImovelPublico($pdo, $id);
        if ($imovel !== null) {
            $fotos = obterFotosImovel($pdo, (int) $imovel['id']);
            $videos = obterVideosImovel($pdo, (int) $imovel['id']);
            try {
                $codigoCurto = obterOuCriarCodigoCurto($pdo, $imovel);
            } catch (Throwable $erroLink) {
                error_log('Erro ao gerar link curto do imóvel: ' . $erroLink->getMessage());
            }
        }
    } catch (Throwable $erro) {
        error_log('Erro ao carregar detalhe público do imóvel: ' . $erro->getMessage());
        $erroDetalhe = true;
    }
}

if (!$imovel) {
    http_response_code($erroDetalhe ? 500 : 404);
}

$galeria = [];
if ($imovel) {
    if ($imovel['imagem_principal']) {
        $galeria[] = $imovel['imagem_principal'];
    }
    foreach ($fotos as $foto) {
        if (!in_array($foto['caminho'], $galeria, true)) {
            $galeria[] = $foto['caminho'];
        }
    }
    if (!$galeria) {
        $galeria[] = 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80';
    }
}
$urlCompartilhamento = $imovel
    ? ($codigoCurto !== null ? urlCurtaImovel($codigoCurto) : urlAbsolutaSite('imovel.php?id=' . (int) $imovel['id']))
    : urlAbsolutaSite('catalogo.php');
$descricaoSocial = $imovel ? ($imovel['descricao_curta'] ?: $imovel['titulo']) : t('property.not_found');
$imagemSocial = $imovel && $galeria ? urlAbsolutaSite((string) $galeria[0]) : urlAbsolutaSite('assets/images/logo-dark.png');
$rotaCanonica = $imovel ? 'imovel/' . (int) $imovel['id'] : 'imoveis';
$urlCanonica = urlSeoPublica($rotaCanonica);
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<meta name="description" content="<?= e($descricaoSocial) ?>">
<meta name="robots" content="<?= $imovel ? 'index, follow' : 'noindex, follow' ?>">
<title><?= $imovel ? e($imovel['titulo']) . ' | Jota Imóveis' : e(t('property.not_found')) . ' | Jota Imóveis' ?></title>
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica($rotaCanonica, 'pt')) ?>"><link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica($rotaCanonica, 'es')) ?>"><link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica($rotaCanonica, 'pt')) ?>">
<?php if ($imovel): ?>
<meta property="og:title" content="<?= e($imovel['titulo']) ?> | Jota Imóveis">
<meta property="og:description" content="<?= e($descricaoSocial) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="<?= e($imovel['titulo']) ?> em Ciudad del Este">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($imovel['titulo']) ?> | Jota Imóveis">
<meta name="twitter:description" content="<?= e($descricaoSocial) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="detail">
<a class="floating-instagram" href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Jota Imóveis"><i class="fa-brands fa-instagram"></i></a>
<a class="floating-wa" href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>
<header id="header">
  <div class="container"><div class="header-inner">
    <a href="<?= e(urlComIdioma('index.php')) ?>" class="logo"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a>
    <nav class="nav-links"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="active"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="links.php"><?= e(t('nav.links')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></nav>
    <div class="language-switcher" aria-label="Idioma"><a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>">PT</a><span>|</span><a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>">ES</a></div>
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="<?= e(t('theme.activate_dark')) ?>" aria-pressed="false"><i class="fa-solid fa-moon"></i><span><?= e(t('theme.dark')) ?></span></button>
    <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu"><span></span><span></span><span></span></button>
  </div></div>
  <nav class="mobile-menu" id="mobile-menu"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="links.php"><?= e(t('nav.links')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></nav>
</header>

<main class="public-detail-page">
  <?php if (!$imovel): ?>
    <section class="section"><div class="container"><div class="catalog-empty"><i class="fa-solid fa-house-circle-xmark"></i><h1 class="section-title"><?= e(t('property.not_found')) ?></h1><p><?= e(t('property.not_found_text')) ?></p><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-primary"><?= e(t('common.back_catalog')) ?></a></div></div></section>
  <?php else: ?>
    <div class="container public-detail-shell">
      <a class="btn-back public-detail-back" href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-arrow-left"></i> <?= e(t('common.back_catalog')) ?></a>

      <section class="detail-top-grid">
        <div class="detail-top-gallery">
          <section class="detail-carousel" data-detail-carousel tabindex="0" aria-label="<?= e(t('property.gallery')) ?>">
            <div class="detail-carousel-stage">
              <?php foreach ($galeria as $indice => $imagem): ?>
                <figure class="detail-carousel-slide <?= $indice === 0 ? 'active' : '' ?>" data-carousel-slide aria-hidden="<?= $indice === 0 ? 'false' : 'true' ?>">
                  <img src="<?= e($imagem) ?>" alt="<?= e($imovel['titulo']) ?> — foto <?= $indice + 1 ?>" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80'">
                </figure>
              <?php endforeach; ?>
              <div class="detail-carousel-count"><span data-carousel-current>1</span> / <?= count($galeria) ?></div>
              <?php if (count($galeria) > 1): ?>
                <button type="button" class="detail-carousel-arrow previous" data-carousel-previous aria-label="<?= idiomaAtual() === 'es' ? 'Imagen anterior' : 'Imagem anterior' ?>"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="detail-carousel-arrow next" data-carousel-next aria-label="<?= idiomaAtual() === 'es' ? 'Siguiente imagen' : 'Próxima imagem' ?>"><i class="fa-solid fa-chevron-right"></i></button>
              <?php endif; ?>
            </div>
            <?php if (count($galeria) > 1): ?>
              <div class="detail-carousel-thumbs" aria-label="<?= idiomaAtual() === 'es' ? 'Miniaturas de la galería' : 'Miniaturas da galeria' ?>">
                <?php foreach ($galeria as $indice => $imagem): ?>
                  <button type="button" class="detail-carousel-thumb <?= $indice === 0 ? 'active' : '' ?>" data-carousel-thumb="<?= $indice ?>" aria-label="Ver foto <?= $indice + 1 ?>"><img src="<?= e($imagem) ?>" loading="lazy" alt="Miniatura de <?= e($imovel['titulo']) ?> — foto <?= $indice + 1 ?>"></button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>
        </div>

        <aside class="detail-property-panel">
          <div class="public-detail-badges"><span class="badge <?= $imovel['status'] === 'reservado' ? 'badge-gold' : 'badge-green' ?>"><?= e(rotuloStatusImovel($imovel['status'])) ?></span><?php if ((int) $imovel['destaque'] === 1): ?><span class="badge badge-gold"><?= idiomaAtual() === 'es' ? 'Destacado' : 'Destaque' ?></span><?php endif; ?></div>
          <h1><?= e($imovel['titulo']) ?></h1>
          <div class="detail-panel-location"><span><i class="fa-solid fa-location-dot"></i><?= e($imovel['regiao']) ?></span><span><i class="fa-solid fa-graduation-cap"></i><?= e($imovel['faculdade_proxima']) ?></span></div>
          <div class="detail-panel-price"><small>Valor de <?= e(strtolower($imovel['finalidade'])) ?></small><strong><?= e(formatarPreco($imovel['preco'], $imovel['moeda'])) ?></strong></div>
          <div class="detail-hero-actions">
            <a href="https://wa.me/5581981547659?text=<?= rawurlencode('Olá, tenho interesse no imóvel: ' . $imovel['titulo']) ?>" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            <button type="button" class="btn btn-outline detail-share-button" data-share-url="<?= e($urlCompartilhamento) ?>" data-share-title="<?= e($imovel['titulo']) ?>" onclick="shareProperty(this)"><i class="fa-solid fa-arrow-up-from-bracket"></i> Compartilhar</button>
          </div>
          <div class="detail-contact-assurance"><i class="fa-solid fa-comments"></i><div><strong><?= e(t('property.direct')) ?></strong><span><?= e(t('property.direct_text')) ?></span></div></div>
          <div class="detail-summary-heading"><i class="fa-solid fa-list-check"></i><span><?= e(t('property.summary')) ?></span></div>
          <div class="detail-summary-grid" aria-label="<?= e(t('property.summary')) ?>">
            <div class="detail-summary-card"><i class="fa-solid fa-bed"></i><div><strong><?= (int) $imovel['quartos'] ?></strong><span><?= e(t('property.bedrooms')) ?></span></div></div>
            <div class="detail-summary-card"><i class="fa-solid fa-shower"></i><div><strong><?= (int) $imovel['banheiros'] ?></strong><span><?= e(t('property.bathrooms')) ?></span></div></div>
            <div class="detail-summary-card"><i class="fa-solid fa-car"></i><div><strong><?= (int) $imovel['vagas'] ?></strong><span><?= e(t('property.parking')) ?></span></div></div>
            <div class="detail-summary-card"><i class="fa-solid fa-ruler-combined"></i><div><strong><?= e(number_format((float) $imovel['area'], 0, ',', '.')) ?>m²</strong><span><?= e(t('property.area')) ?></span></div></div>
            <div class="detail-summary-card"><i class="fa-solid fa-building"></i><div><strong><?= e($imovel['tipo']) ?></strong><span><?= e(t('property.type')) ?></span></div></div>
            <div class="detail-summary-card"><i class="fa-solid fa-couch"></i><div><strong><?= (int) $imovel['mobiliado'] === 1 ? (idiomaAtual() === 'es' ? 'Sí' : 'Sim') : (idiomaAtual() === 'es' ? 'No' : 'Não') ?></strong><span><?= e(t('property.furnished')) ?></span></div></div>
          </div>
        </aside>
      </section>

      <div class="detail-content-grid">
        <section class="detail-content-card detail-description-card">
          <div class="detail-section-heading"><span><?= e(t('property.about_tag')) ?></span><h2><?= e(t('property.about')) ?></h2></div>
          <div class="detail-desc"><p><?= nl2br(e($imovel['descricao_completa'] ?: $imovel['descricao_curta'] ?: t('property.more'))) ?></p></div>
        </section>

        <aside class="detail-content-card detail-info-card">
          <div class="detail-section-heading"><span><?= idiomaAtual() === 'es' ? 'Detalles' : 'Detalhes' ?></span><h2><?= idiomaAtual() === 'es' ? 'Información adicional' : 'Informações adicionais' ?></h2></div>
          <dl class="detail-info-list">
            <div><dt><?= idiomaAtual() === 'es' ? 'Finalidad' : 'Finalidade' ?></dt><dd><?= e($imovel['finalidade']) ?></dd></div>
            <div><dt><?= idiomaAtual() === 'es' ? 'Referencia' : 'Referência' ?></dt><dd>#<?= (int) $imovel['id'] ?></dd></div>
          </dl>
        </aside>
      </div>

      <?php if ($videos): ?>
        <section class="detail-content-card detail-videos-section">
          <div class="detail-section-heading"><span><?= e(t('property.media')) ?></span><h2><?= e(t('property.videos')) ?></h2></div>
          <div class="detail-videos-grid">
            <?php foreach ($videos as $video): ?>
              <?php $embedYoutube = $video['tipo'] === 'youtube' ? obterEmbedYoutube((string) $video['url']) : null; ?>
              <article class="detail-video-card">
                <?php if ($embedYoutube): ?>
                  <div class="detail-video-frame">
                    <iframe src="<?= e($embedYoutube) ?>" title="<?= e($video['titulo']) ?>" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                  </div>
                <?php else: ?>
                  <div class="detail-video-placeholder"><i class="fa-solid fa-circle-play"></i><span><?= e(ucfirst(str_replace('_', ' ', (string) $video['tipo']))) ?></span></div>
                <?php endif; ?>
                <div class="detail-video-copy">
                  <h3><?= e($video['titulo']) ?></h3>
                  <?php if (!$embedYoutube): ?><a href="<?= e($video['url']) ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-arrow-up-right-from-square"></i> <?= e(t('property.watch')) ?></a><?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <section class="detail-content-card detail-location-card <?= $imovel['latitude'] === null || $imovel['longitude'] === null ? 'no-map' : '' ?>">
        <div class="detail-location-copy">
          <div class="detail-section-heading"><span><?= e(t('property.location')) ?></span><h2><?= e(t('property.location_title')) ?></h2></div>
          <p><i class="fa-solid fa-location-dot"></i><?= e($imovel['endereco']) ?></p>
          <p><i class="fa-solid fa-map"></i><?= e($imovel['regiao']) ?></p>
        </div>
        <?php if ($imovel['latitude'] !== null && $imovel['longitude'] !== null): ?><div id="detail-map-public" data-lat="<?= e($imovel['latitude']) ?>" data-lng="<?= e($imovel['longitude']) ?>" data-title="<?= e($imovel['titulo']) ?>"></div><?php endif; ?>
      </section>
    </div>
  <?php endif; ?>
</main>

<footer id="site-footer"><div class="container"><div class="footer-grid"><div class="footer-brand"><a class="logo" href="<?= e(urlComIdioma('index.php')) ?>"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a><p><?= idiomaAtual() === 'es' ? 'Alquiler de apartamentos en Ciudad del Este.' : 'Aluguel de apartamentos em Ciudad del Este.' ?></p><div class="footer-social"><a href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div></div><div class="footer-col"><h4><?= e(t('common.navigation')) ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></div></div><div class="footer-col"><h4><?= e(t('common.service')) ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a><a href="https://wa.me/5581981547659">WhatsApp</a></div></div><div class="footer-col"><h4><?= e(t('nav.contact')) ?></h4><div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>81 981547659</span></div><div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div></div></div></div><div style="border-top:1px solid rgba(255,255,255,0.08)"><div class="container"><div class="footer-bottom"><p><?= e(t('common.rights')) ?></p><a href="<?= $adminLogado ? 'admin.php' : 'login.php' ?>" class="footer-owner-access"><?= e($adminLogado ? t('common.panel') : t('common.owner')) ?></a></div></div></div></footer>

<div class="developer-credit-bar"><span class="developer-credit">Desenvolvido por <a href="https://kalyd-dev.vercel.app/" target="_blank" rel="noopener noreferrer">Kalyd.dev</a></span></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
