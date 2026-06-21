<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';

$adminLogado = estaLogado();
$fotoPrincipal = 'assets/images/jonas-fundador-hero.png';
$urlCanonica = urlSeoPublica('sobre');
$imagemSocial = urlAbsolutaSite($fotoPrincipal);
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<title><?= e(t('about.title')) ?></title>
<meta name="description" content="<?= e(t('about.description')) ?>">
<meta name="robots" content="index, follow">
<meta property="og:title" content="<?= e(t('about.title')) ?>">
<meta property="og:description" content="<?= e(t('about.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="Jonas, fundador da JOTA Imóveis">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e(t('about.title')) ?>">
<meta name="twitter:description" content="<?= e(t('about.description')) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('sobre', 'pt')) ?>">
<link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('sobre', 'es')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('sobre', 'pt')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="about">
<a class="floating-instagram" href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Jota Imóveis"><i class="fa-brands fa-instagram"></i></a>
<a class="floating-wa" href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<header id="header">
  <div class="container"><div class="header-inner">
    <a href="<?= e(urlComIdioma('index.php')) ?>" class="logo"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a>
    <nav class="nav-links">
      <a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a>
      <a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a>
      <a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a>
      <a href="<?= e(urlComIdioma('sobre.php')) ?>" class="active"><?= e(t('nav.about')) ?></a>
      <a href="links.php"><?= e(t('nav.links')) ?></a>
      <a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a>
    </nav>
    <div class="language-switcher" aria-label="Idioma"><a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>" lang="pt">PT</a><span>|</span><a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>" lang="es">ES</a></div>
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="<?= e(t('theme.activate_dark')) ?>" aria-pressed="false"><i class="fa-solid fa-moon"></i><span><?= e(t('theme.dark')) ?></span></button>
    <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu"><span></span><span></span><span></span></button>
  </div></div>
  <nav class="mobile-menu" id="mobile-menu"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="links.php"><?= e(t('nav.links')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></nav>
</header>

<main id="page-about">
  <section class="about-page-hero">
    <div class="container container-wide about-page-hero-grid">
      <div class="about-page-hero-copy">
        <div class="section-tag"><?= e(t('about.tag')) ?></div>
        <h1><?= e(t('about.hero_title')) ?></h1>
        <h2><?= e(t('about.hero_subtitle')) ?></h2>
        <p><?= e(t('about.hero_text')) ?></p>
        <div class="about-page-hero-actions"><a href="<?= e(urlComIdioma('catalogo.php')) ?>" class="btn btn-primary"><?= e(t('home.available')) ?></a><a href="https://wa.me/5581981547659" class="btn btn-outline" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.whatsapp')) ?></a></div>
      </div>
      <figure class="about-page-hero-photo"><img src="<?= e($fotoPrincipal) ?>" width="740" height="1600" alt="Jonas, fundador da JOTA Imóveis"></figure>
    </div>
  </section>

  <section class="section about-founder-section">
    <div class="container about-founder-grid">
      <div><div class="section-tag"><?= e(t('about.jonas_tag')) ?></div><h2 class="section-title"><?= e(t('about.jonas_title')) ?></h2></div>
      <div class="about-story-copy"><p class="about-story-lead"><?= e(t('about.jonas_p1')) ?></p><p><?= e(t('about.jonas_p2')) ?></p><p><?= e(t('about.jonas_p3')) ?></p><p class="about-story-highlight"><?= e(t('about.jonas_p4')) ?></p></div>
    </div>
  </section>

  <section class="section about-purpose-section">
    <div class="container container-wide">
      <div class="about-section-heading"><div class="section-tag"><?= e(t('about.why_tag')) ?></div><h2 class="section-title"><?= e(t('about.why_title')) ?></h2><p class="section-sub"><?= e(t('about.why_text')) ?></p></div>
      <div class="about-purpose-grid">
        <article><span>01</span><h3><?= e(t('about.card1_title')) ?></h3><p><?= e(t('about.card1_text')) ?></p></article>
        <article><span>02</span><h3><?= e(t('about.card2_title')) ?></h3><p><?= e(t('about.card2_text')) ?></p></article>
        <article><span>03</span><h3><?= e(t('about.card3_title')) ?></h3><p><?= e(t('about.card3_text')) ?></p></article>
      </div>
    </div>
  </section>

  <section class="section about-mission-section">
    <div class="container container-wide about-mission-grid">
      <figure class="about-mission-photo"><img src="assets/images/jonas-fundador-missao.png" width="743" height="1600" loading="lazy" alt="Jonas, fundador da JOTA Imóveis"></figure>
      <div class="about-mission-copy"><div class="section-tag"><?= e(t('about.mission_tag')) ?></div><h2 class="section-title"><?= e(t('about.mission_title')) ?></h2><p><?= e(t('about.mission_p1')) ?></p><p><?= e(t('about.mission_p2')) ?></p><div class="about-mission-signature"><span>Jonas</span><small><?= e(t('about.founder_role')) ?></small></div></div>
    </div>
  </section>

  <section class="section about-audience-section">
    <div class="container"><div class="about-section-heading"><div class="section-tag"><?= e(t('about.audience_tag')) ?></div><h2 class="section-title"><?= e(t('about.audience_title')) ?></h2></div><div class="about-audience-grid"><span><i class="fa-solid fa-stethoscope"></i><?= e(t('about.audience1')) ?></span><span><i class="fa-solid fa-graduation-cap"></i><?= e(t('about.audience2')) ?></span><span><i class="fa-solid fa-people-roof"></i><?= e(t('about.audience3')) ?></span><span><i class="fa-solid fa-briefcase"></i><?= e(t('about.audience4')) ?></span><span><i class="fa-solid fa-shield-heart"></i><?= e(t('about.audience5')) ?></span></div></div>
  </section>

  <div class="cta-banner"><div class="container"><h2><?= e(t('about.cta_title')) ?></h2><p><?= e(t('about.cta_text')) ?></p><div class="cta-buttons"><a class="btn btn-primary" href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-building"></i> <?= e(t('home.available')) ?></a><a class="btn btn-outline-white" href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> <?= e(t('common.whatsapp')) ?></a></div></div></div>
</main>

<footer id="site-footer"><div class="container"><div class="footer-grid"><div class="footer-brand"><a class="logo" href="<?= e(urlComIdioma('index.php')) ?>"><span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span><div class="logo-text">Jota <span>Imóveis</span></div></a><p><?= e(t('about.hero_subtitle')) ?></p><div class="footer-social"><a href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" title="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div></div><div class="footer-col"><h4><?= e(t('common.navigation')) ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('index.php')) ?>"><?= e(t('nav.home')) ?></a><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('nav.properties')) ?></a><a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a><a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a><a href="<?= e(urlComIdioma('contato.php')) ?>"><?= e(t('nav.contact')) ?></a></div></div><div class="footer-col"><h4><?= e(t('common.service')) ?></h4><div class="footer-links"><a href="<?= e(urlComIdioma('catalogo.php')) ?>"><?= e(t('home.available')) ?></a><a href="https://wa.me/5581981547659" target="_blank"><?= e(t('common.whatsapp')) ?></a></div></div><div class="footer-col"><h4><?= e(t('nav.contact')) ?></h4><div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>81 981547659</span></div><div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><span>81 981547659</span></div><div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div></div></div></div><div style="border-top:1px solid rgba(255,255,255,.08)"><div class="container"><div class="footer-bottom"><p><?= e(t('common.rights')) ?></p><a href="<?= $adminLogado ? 'admin.php' : 'login.php' ?>" class="footer-owner-access"><?= e($adminLogado ? t('common.panel') : t('common.owner')) ?></a></div></div></div></footer>
<div class="developer-credit-bar"><span class="developer-credit">Desenvolvido por <a href="https://kalyd-dev.vercel.app/" target="_blank" rel="noopener noreferrer">Kalyd.dev</a></span></div>
<script src="assets/js/script.js"></script>
</body>
</html>
