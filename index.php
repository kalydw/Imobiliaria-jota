<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';

$adminLogado = estaLogado();

$destaques = [];
$erroDestaques = false;
$imagemHero = imagemHeroPadrao();
try {
    $pdo = conectarBanco();
    $destaques = listarDestaquesPublicos($pdo, 3);
    $imagemHero = obterImagemHero($pdo) ?? $imagemHero;
} catch (Throwable $erro) {
    error_log('Erro ao carregar imóveis da home: ' . $erro->getMessage());
    $erroDestaques = true;
}
$urlCanonica = urlSeoPublica();
$imagemSocial = urlAbsolutaSite($imagemHero);
$logoSeo = urlAbsolutaSite('assets/images/logo-dark.png');
$dadosEstruturados = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => ['Organization', 'RealEstateAgent'],
            '@id' => $urlCanonica . '#organization',
            'name' => 'JOTA Imóveis',
            'url' => $urlCanonica,
            'logo' => ['@type' => 'ImageObject', 'url' => $logoSeo],
            'telephone' => '+5581981547659',
            'areaServed' => ['@type' => 'City', 'name' => 'Ciudad del Este'],
            'sameAs' => ['https://www.instagram.com/imoveisjotacde/'],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $urlCanonica . '#website',
            'url' => $urlCanonica,
            'name' => 'JOTA Imóveis',
            'publisher' => ['@id' => $urlCanonica . '#organization'],
            'inLanguage' => ['pt-BR', 'es'],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<meta name="description" content="<?= e(t('home.description')) ?>">
<meta name="robots" content="index, follow">
<meta name="keywords" content="apartamentos Ciudad del Este, aluguel Paraguai, apartamentos para estudantes, UCP, Universidad del Este, UNINTER, Região do Lago, Avenida São José, Plaza City">
<meta name="author" content="Jota Imóveis">
<meta property="og:title" content="<?= e(t('home.title')) ?>">
<meta property="og:description" content="<?= e(t('home.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="JOTA Imóveis em Ciudad del Este">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e(t('home.title')) ?>">
<meta name="twitter:description" content="<?= e(t('home.description')) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<title><?= e(t('home.title')) ?></title>
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('', 'pt')) ?>">
<link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('', 'es')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('', 'pt')) ?>">
<script type="application/ld+json"><?= json_encode($dadosEstruturados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="home">
<!-- TOAST -->
<div class="toast" id="toast"><i class="fa-solid fa-check-circle"></i><span id="toast-msg">Mensagem enviada com sucesso!</span></div>

<!-- FLOATING WA -->
<a class="floating-instagram" href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Jota Imóveis"><i class="fa-brands fa-instagram"></i></a>
<a class="floating-wa" href="https://wa.me/5581981547659?text=Olá,%20gostaria%20de%20encontrar%20um%20apartamento%20em%20Ciudad%20del%20Este!" target="_blank" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<!-- HEADER -->
<header id="header">
  <div class="container">
    <div class="header-inner">
      <a href="<?= e(urlComIdioma('index.php')) ?>" class="logo">
        <span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span>
        <div class="logo-text">Jota <span>Imóveis</span></div>
      </a>
      <nav class="nav-links">
        <a href="<?= e(urlComIdioma('index.php')) ?>" class="active" id="nav-home"><?= e(t('nav.home')) ?></a>
        <a href="<?= e(urlComIdioma('catalogo.php')) ?>" id="nav-catalog"><?= e(t('nav.properties')) ?></a>
        <a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a>
        <a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a>
        <a href="links.php"><?= e(t('nav.links')) ?></a>
        <a href="<?= e(urlComIdioma('contato.php')) ?>" id="nav-contact"><?= e(t('nav.contact')) ?></a>
      </nav>
      <div class="language-switcher" aria-label="Idioma"><a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>" lang="pt">PT</a><span>|</span><a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>" lang="es">ES</a></div>
      <button type="button" class="theme-toggle" data-theme-toggle aria-label="<?= e(t('theme.activate_dark')) ?>" aria-pressed="false"><i class="fa-solid fa-moon"></i><span><?= e(t('theme.dark')) ?></span></button>
      <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <nav class="mobile-menu" id="mobile-menu">
    <a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a>
    <a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a>
    <a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a>
    <a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a>
    <a href="links.php"><?= e(t('nav.links')) ?></a>
    <a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a>
  </nav>
</header>
<main id="page-home">

<!-- HERO -->
<section id="hero" class="home-welcome-hero">
  <div class="hero-bg" style="background-image:url('<?= e($imagemHero) ?>')"></div>
  <div class="hero-overlay"></div>
  <div class="container container-wide home-hero-layout">
    <div class="hero-content">
      <div class="hero-tag"><?= e(t('home.hero_tag')) ?></div>
      <h1 class="hero-title"><?= e(t('home.hero_title_before')) ?> <span>Ciudad del Este</span> <?= e(t('home.hero_title_after')) ?></h1>
      <p class="hero-sub"><?= e(t('home.hero_sub')) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-building"></i> <?= e(t('home.available')) ?></a>
        <a class="btn btn-outline-white" href="https://wa.me/5581981547659" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.whatsapp')) ?></a>
        <a class="btn home-hero-regions" href="<?= e(urlComIdioma('regioes.php')) ?>"><i class="fa-solid fa-map-location-dot"></i> <?= e(t('home.regions')) ?></a>
      </div>
      <div class="hero-assurances">
        <span><i class="fa-solid fa-check"></i> <?= e(t('home.objective')) ?></span>
        <span><i class="fa-solid fa-check"></i> <?= e(t('home.direct')) ?></span>
        <span><i class="fa-solid fa-check"></i> <?= e(t('home.calm')) ?></span>
      </div>
    </div>
    <aside class="home-hero-guide">
      <div class="home-hero-guide-icon"><i class="fa-solid fa-key"></i></div>
      <span><?= e(t('home.start')) ?></span>
      <h2><?= e(t('home.direct_title')) ?></h2>
      <nav aria-label="Atalhos para encontrar um imóvel">
        <a href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-building"></i><span><?= e(t('home.options')) ?></span><i class="fa-solid fa-arrow-right"></i></a>
        <a href="<?= e(urlComIdioma('regioes.php')) ?>"><i class="fa-solid fa-map-location-dot"></i><span><?= e(t('home.strategic_regions')) ?></span><i class="fa-solid fa-arrow-right"></i></a>
        <a href="https://wa.me/5581981547659" target="_blank"><i class="fa-brands fa-whatsapp"></i><span><?= e(t('common.whatsapp')) ?></span><i class="fa-solid fa-arrow-right"></i></a>
      </nav>
    </aside>
  </div>
  <div class="hero-scroll" onclick="scrollTo('home-welcome')">
    <div class="hero-scroll-line"></div>
    <span><?= e(t('home.explore')) ?></span>
  </div>
</section>

<!-- WELCOME -->
<section class="section home-welcome-section" id="home-welcome">
  <div class="container container-wide home-welcome-grid">
    <div class="home-welcome-copy">
      <div class="section-tag"><?= e(t('home.welcome_tag')) ?></div>
      <h2 class="section-title"><?= e(t('home.hero_tag')) ?></h2>
      <p class="section-sub"><?= e(t('home.welcome_text')) ?></p>
      <a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="home-text-link"><?= e(t('home.full_catalog')) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="home-welcome-points">
      <article><span>01</span><div><h3><?= e(t('home.understand')) ?></h3><p><?= e(t('home.understand_text')) ?></p></div></article>
      <article><span>02</span><div><h3><?= e(t('home.compare')) ?></h3><p><?= e(t('home.compare_text')) ?></p></div></article>
      <article><span>03</span><div><h3><?= e(t('home.talk')) ?></h3><p><?= e(t('home.talk_text')) ?></p></div></article>
    </div>
  </div>
</section>

<!-- HOW WE HELP -->
<section class="section home-help-section">
  <div class="container container-wide">
    <div class="home-help-heading">
      <div><div class="section-tag"><?= e(t('home.help_tag')) ?></div><h2 class="section-title"><?= e(t('home.help_title')) ?></h2></div>
      <p><?= e(t('home.help_text')) ?></p>
    </div>
    <div class="home-help-grid">
      <article><div class="home-help-icon"><i class="fa-solid fa-comments"></i></div><span><?= e(t('home.personal')) ?></span><p><?= e(t('home.personal_text')) ?></p></article>
      <article><div class="home-help-icon"><i class="fa-solid fa-house-circle-check"></i></div><span><?= e(t('home.selected')) ?></span><p><?= e(t('home.selected_text')) ?></p></article>
      <article><div class="home-help-icon"><i class="fa-solid fa-sliders"></i></div><span><?= e(t('home.easy_search')) ?></span><p><?= e(t('home.easy_search_text')) ?></p></article>
      <article><div class="home-help-icon"><i class="fa-solid fa-map-location-dot"></i></div><span><?= e(t('home.location')) ?></span><p><?= e(t('home.location_text')) ?></p></article>
    </div>
  </div>
</section>

<!-- FEATURED PROPERTIES -->
<section class="section home-featured-section">
  <div class="container container-wide">
    <div class="properties-header">
      <div>
        <div class="section-tag"><?= e(t('home.featured')) ?></div>
        <h2 class="section-title"><?= e(t('home.featured_title')) ?></h2>
        <p class="section-sub"><?= e(t('home.featured_text')) ?></p>
        <div class="home-featured-microcopy"><span><i class="fa-solid fa-camera"></i> <?= e(t('home.photos')) ?></span><span><i class="fa-solid fa-location-dot"></i> <?= e(t('home.region_identified')) ?></span><span><i class="fa-brands fa-whatsapp"></i> <?= e(t('home.direct')) ?></span></div>
      </div>
      <a class="btn btn-outline" href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('home.all_properties')) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <?php if ($erroDestaques): ?>
      <div class="catalog-empty"><p><?= e(t('home.load_error')) ?></p><div class="property-empty-actions"><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-outline">Ir para o catálogo</a><a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> Falar com a equipe</a></div></div>
    <?php elseif (!$destaques): ?>
      <div class="catalog-empty"><p><?= e(t('home.no_featured')) ?></p><div class="property-empty-actions"><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-outline">Ver catálogo completo</a><a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> Pedir orientação</a></div></div>
    <?php else: ?>
      <div class="properties-grid" id="featured-grid-db">
        <?php foreach ($destaques as $imovel) echo renderizarCardImovel($imovel); ?>
        <?php if (count($destaques) < 3): ?>
          <aside class="property-support-card"><i class="fa-solid fa-compass"></i><span><?= e(t('home.continue')) ?></span><h3><?= e(t('home.other_options')) ?></h3><p><?= e(t('home.catalog_help')) ?></p><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-outline-white"><?= e(t('common.catalog')) ?></a></aside>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- WHY JOTA -->
<section class="section home-benefits-section">
  <div class="container container-wide">
    <div class="home-section-heading">
      <div class="section-tag"><?= e(t('home.why')) ?></div>
      <h2 class="section-title"><?= e(t('home.decide')) ?></h2>
      <p class="section-sub"><?= e(t('home.experience')) ?></p>
    </div>
    <div class="home-benefits-grid">
      <article><div class="home-benefit-icon"><i class="fa-solid fa-location-dot"></i></div><h3><?= e(t('home.location')) ?></h3><p>Região, endereço e referências próximas apresentados de forma clara.</p></article>
      <article><div class="home-benefit-icon"><i class="fa-solid fa-images"></i></div><h3><?= e(t('home.organized')) ?></h3><p><?= e(t('home.organized_text')) ?></p></article>
      <article><div class="home-benefit-icon"><i class="fa-brands fa-whatsapp"></i></div><h3><?= e(t('home.easy_contact')) ?></h3><p><?= e(t('home.easy_contact_text')) ?></p></article>
    </div>
  </div>
</section>

<!-- GUIDANCE -->
<section class="section home-guidance-section">
  <div class="container container-wide home-guidance-panel">
    <div>
      <div class="section-tag"><?= e(t('home.routines')) ?></div>
      <h2 class="section-title"><?= e(t('home.moment')) ?></h2>
      <p class="section-sub"><?= e(t('home.moment_text')) ?></p>
    </div>
    <div class="home-guidance-audiences">
      <span><i class="fa-solid fa-graduation-cap"></i> <?= e(t('home.students')) ?></span>
      <span><i class="fa-solid fa-people-roof"></i> <?= e(t('home.families')) ?></span>
      <span><i class="fa-solid fa-briefcase"></i> <?= e(t('home.new_routines')) ?></span>
    </div>
  </div>
</section>

<!-- REGIONS CALLOUT -->
<section class="section home-regions-section">
  <div class="container container-wide">
    <div class="home-regions-callout">
      <div class="home-regions-icon"><i class="fa-solid fa-map-location-dot"></i></div>
      <div><div class="section-tag"><?= e(t('home.city')) ?></div><h2><?= e(t('home.choose_region')) ?></h2><p><?= e(t('home.region_summary')) ?></p></div>
      <a href="<?= e(urlComIdioma('regioes.php')) ?>" class="btn btn-outline"><?= e(t('home.regions')) ?> <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- VERSE -->
<section class="home-verse-section" aria-label="Salmos 128:2">
  <div class="container">
    <blockquote class="home-verse-card">
      <p>Você comerá do fruto do seu trabalho, será bem-aventurado e próspero.</p>
      <cite>Salmos 128:2</cite>
    </blockquote>
  </div>
</section>

<!-- CTA -->
<div class="cta-banner">
  <div class="container">
    <h2><?= e(t('home.final_title')) ?></h2>
    <p><?= e(t('home.final_text')) ?></p>
    <div class="cta-buttons">
      <a class="btn btn-primary" href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-building"></i> <?= e(t('home.available')) ?></a>
      <a class="btn btn-outline-white" href="https://wa.me/5581981547659" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.whatsapp')) ?></a>
    </div>
  </div>
</div>

</main><!-- end page-home -->
<!-- ==================== DETAIL VIEW ==================== -->
<div id="detail-view">
  <div class="container" style="padding-top:24px;padding-bottom:24px">
    <button class="btn-back" onclick="closeDetail()"><i class="fa-solid fa-arrow-left"></i> <?= e(t('common.back_catalog')) ?></button>
  </div>
  <div id="detail-content"></div>
</div>


<!-- FOOTER -->
<footer id="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="logo" href="<?= e(urlComIdioma('index.php')) ?>">
          <span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span>
          <div class="logo-text">Jota <span>Imóveis</span></div>
        </a>
        <p><?= idiomaAtual() === 'es' ? 'Alquiler de apartamentos en Ciudad del Este para estudiantes y quienes desean vivir cerca de universidades, hospitales y zonas estratégicas.' : 'Aluguel de apartamentos em Ciudad del Este para estudantes e quem busca morar perto de faculdades, hospitais e regiões estratégicas.' ?></p>
        <div class="footer-social">
          <a href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://wa.me/5581981547659" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h4><?= e(t('common.navigation')) ?></h4>
        <div class="footer-links">
          <a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a>
          <a href="<?= e(urlComIdioma('catalogo.php')) ?>">Catálogo de Apartamentos</a>
          <a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a>
          <a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a>
          <a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a>
          <a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a>
        </div>
      </div>
      <div class="footer-col">
        <h4><?= idiomaAtual() === 'es' ? 'Zonas y perfiles' : 'Regiões e Perfil' ?></h4>
        <div class="footer-links">
          <a href="<?= e(urlComIdioma('catalogo.php')) ?>">Apartamentos para estudantes</a>
          <a href="<?= e(urlComIdioma('catalogo.php')) ?>">Próximos à UCP</a>
          <a href="<?= e(urlComIdioma('regioes.php')) ?>">Região do Lago</a>
          <a href="<?= e(urlComIdioma('regioes.php')) ?>">Plaza City / UCP</a>
          <a href="<?= e(urlComIdioma('regioes.php')) ?>">Avenida São José</a>
          <a href="<?= e(urlComIdioma('catalogo.php')) ?>">Próximos à UNINTER</a>
        </div>
      </div>
      <div class="footer-col">
        <h4><?= e(t('nav.contact')) ?></h4>
        <div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>81 981547659</span></div>
        <div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><span>81 981547659</span></div>
        <div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div>
        <div class="footer-contact-item"><i class="fa-solid fa-location-dot"></i><span>Ciudad del Este<br>Paraguai</span></div>
      </div>
    </div>
  </div>
  <div style="border-top:1px solid rgba(255,255,255,0.08);margin-top:0">
    <div class="container">
      <div class="footer-bottom" style="padding:20px 0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <p style="font-size:13px;color:rgba(255,255,255,0.3)"><?= e(t('common.rights')) ?></p>
        <div style="display:flex;gap:16px">
          <a href="<?= $adminLogado ? 'admin.php' : 'login.php' ?>" class="footer-owner-access"><?= e($adminLogado ? t('common.panel') : t('common.owner')) ?></a>
          <a href="#" style="color:rgba(255,255,255,0.4);font-size:13px"><?= idiomaAtual() === 'es' ? 'Política de Privacidad' : 'Política de Privacidade' ?></a>
          <a href="#" style="color:rgba(255,255,255,0.4);font-size:13px"><?= idiomaAtual() === 'es' ? 'Términos de Uso' : 'Termos de Uso' ?></a>
        </div>
      </div>
    </div>
  </div>
</footer>
<div class="developer-credit-bar"><span class="developer-credit">Desenvolvido por <a href="https://kalyd-dev.vercel.app/" target="_blank" rel="noopener noreferrer">Kalyd.dev</a></span></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
