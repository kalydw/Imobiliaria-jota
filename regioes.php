<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';
$adminLogado = estaLogado();
$urlCanonica = urlSeoPublica('regioes');
$imagemSocial = urlAbsolutaSite('assets/images/logo-dark.png');
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<meta name="description" content="<?= e(t('regions.description')) ?>">
<meta name="robots" content="index, follow">
<meta name="keywords" content="apartamentos Ciudad del Este, aluguel Paraguai, apartamentos para estudantes, UCP, Universidad del Este, UNINTER, Região do Lago, Avenida São José, Plaza City">
<meta name="author" content="Jota Imóveis">
<meta property="og:title" content="<?= e(t('regions.title')) ?>">
<meta property="og:description" content="<?= e(t('regions.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="JOTA Imóveis - regiões de Ciudad del Este">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e(t('regions.title')) ?>">
<meta name="twitter:description" content="<?= e(t('regions.description')) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<title><?= e(t('regions.title')) ?></title>
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('regioes', 'pt')) ?>"><link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('regioes', 'es')) ?>"><link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('regioes', 'pt')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="regions">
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
        <a href="<?= e(urlComIdioma('index.php')) ?>" id="nav-home"><?= e(t('nav.home')) ?></a>
        <a href="<?= e(urlComIdioma('catalogo.php')) ?>" id="nav-catalog"><?= e(t('nav.properties')) ?></a>
        <a href="<?= e(urlComIdioma('regioes.php')) ?>" class="active"><?= e(t('nav.regions')) ?></a>
        <a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a>
        <a href="links.php"><?= e(t('nav.links')) ?></a>
        <a href="<?= e(urlComIdioma('contato.php')) ?>" id="nav-contact"><?= e(t('nav.contact')) ?></a>
      </nav>
      <div class="language-switcher" aria-label="Idioma"><a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>">PT</a><span>|</span><a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>">ES</a></div>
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
<main id="page-regions" style="padding-top:72px">
<!-- FACULTIES AND REGIONS -->
<section class="section">
  <div class="container">
    <div style="text-align:center;margin-bottom:40px">
      <div class="section-tag"><?= e(t('regions.tag')) ?></div>
      <h2 class="section-title" style="margin:0 auto"><?= e(t('regions.hero')) ?></h2>
      <p class="section-sub" style="margin:12px auto 0"><?= e(t('regions.hero_text')) ?></p>
    </div>
    <h3 class="quick-group-title"><?= e(t('regions.by_college')) ?></h3>
    <div class="faculty-grid">
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
          <div class="value-title">UCP</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Buena opción para vivir cerca de la UCP, Plaza City y el hospital.' : 'Boa escolha para quem quer ficar perto da UCP, Plaza City e hospital.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_college')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-building-columns"></i></div>
        <div>
          <div class="value-title">Universidad del Este</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Opciones prácticas para estudiantes de la Universidad del Este.' : 'Opções em pontos práticos para quem estuda na Universidad del Este.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_college')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-book-open-reader"></i></div>
        <div>
          <div class="value-title">UNINTER</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Alternativas con fácil acceso para estudiantes de UNINTER.' : 'Alternativas com acesso facilitado para estudantes da UNINTER.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_college')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-location-dot"></i></div>
        <div>
          <div class="value-title"><?= idiomaAtual() === 'es' ? 'Otras universidades' : 'Outras faculdades' ?></div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Informe su universidad, rutina y presupuesto para recibir recomendaciones por WhatsApp.' : 'Informe sua faculdade, rotina e orçamento para receber indicações pelo WhatsApp.' ?></div>
          <a class="btn btn-outline" href="https://wa.me/5581981547659" target="_blank"><?= e(t('regions.ask_whatsapp')) ?></a>
        </div>
      </div>
    </div>
    <h3 class="quick-group-title"><?= e(t('regions.by_region')) ?></h3>
    <div class="faculty-grid">
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-water"></i></div>
        <div>
          <div class="value-title">Região do Lago</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Zona buscada por estudiantes por su ubicación y acceso cotidiano.' : 'Área procurada por estudantes pela localização e acesso à rotina do dia a dia.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_region')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-hospital"></i></div>
        <div>
          <div class="value-title">Plaza City / UCP</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Zona estratégica para la UCP, el hospital y servicios cercanos.' : 'Área estratégica para UCP, hospital e serviços próximos.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_region')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-road"></i></div>
        <div>
          <div class="value-title">Avenida São José</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Una avenida importante para quienes buscan ubicación y fácil acceso.' : 'Uma avenida importante para quem busca localização e facilidade de acesso.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_region')) ?></button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-city"></i></div>
        <div>
          <div class="value-title">Centro / regiões próximas</div>
          <div class="value-desc"><?= idiomaAtual() === 'es' ? 'Buena opción para quienes priorizan comercios, transporte y movilidad.' : 'Boa opção para quem prioriza comércio, transporte e deslocamento rápido.' ?></div>
          <button class="btn btn-outline" onclick="showPage('catalog')"><?= e(t('regions.view_region')) ?></button>
        </div>
      </div>
    </div>
  </div>
</section>


</main>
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
