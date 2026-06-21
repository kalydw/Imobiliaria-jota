<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/auth.php';
$adminLogado = estaLogado();
$statusEnvio = (string) ($_GET['envio'] ?? '');
$urlCanonica = urlSeoPublica('contato');
$imagemSocial = urlAbsolutaSite('assets/images/logo-dark.png');
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
<meta name="description" content="<?= e(t('contact.description')) ?>">
<meta name="robots" content="index, follow">
<meta name="keywords" content="apartamentos Ciudad del Este, aluguel Paraguai, apartamentos para estudantes, UCP, Universidad del Este, UNINTER, Região do Lago, Avenida São José, Plaza City">
<meta name="author" content="Jota Imóveis">
<meta property="og:title" content="<?= e(t('contact.title')) ?>">
<meta property="og:description" content="<?= e(t('contact.description')) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($urlCanonica) ?>">
<meta property="og:image" content="<?= e($imagemSocial) ?>">
<meta property="og:image:alt" content="Atendimento da JOTA Imóveis">
<meta property="og:site_name" content="JOTA Imóveis">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e(t('contact.title')) ?>">
<meta name="twitter:description" content="<?= e(t('contact.description')) ?>">
<meta name="twitter:image" content="<?= e($imagemSocial) ?>">
<title><?= e(t('contact.title')) ?></title>
<link rel="canonical" href="<?= e($urlCanonica) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('contato', 'pt')) ?>"><link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('contato', 'es')) ?>"><link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('contato', 'pt')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="contact">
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
        <a href="<?= e(urlComIdioma('regioes.php')) ?>"><?= e(t('nav.regions')) ?></a>
        <a href="<?= e(urlComIdioma('sobre.php')) ?>"><?= e(t('nav.about')) ?></a>
        <a href="links.php"><?= e(t('nav.links')) ?></a>
        <a href="<?= e(urlComIdioma('contato.php')) ?>" class="active" id="nav-contact"><?= e(t('nav.contact')) ?></a>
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
<div id="page-contact" style="padding-top:72px">
  <section class="section contact-section">
    <div class="container">
      <div style="text-align:center;margin-bottom:48px">
        <div class="section-tag"><?= e(t('contact.tag')) ?></div>
        <h2 class="section-title" style="margin:0 auto"><?= e(t('contact.hero')) ?></h2>
        <p class="section-sub" style="margin:12px auto 0"><?= e(t('contact.hero_text')) ?></p>
      </div>
      <div class="contact-grid">
        <div class="contact-info">
          <h3><?= e(t('contact.info')) ?></h3>
          <div class="contact-items">
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
              <div><div class="contact-item-label"><?= e(t('contact.phone')) ?></div><div class="contact-item-value">81 981547659</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
              <div><div class="contact-item-label">WhatsApp</div><div class="contact-item-value">81 981547659</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
              <div><div class="contact-item-label">E-mail</div><div class="contact-item-value">contato@jotaimoveis.com.py</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div><div class="contact-item-label"><?= e(t('contact.address')) ?></div><div class="contact-item-value">Ciudad del Este, Paraguai</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
              <div><div class="contact-item-label"><?= e(t('contact.hours')) ?></div><div class="contact-item-value">Seg–Sex: 08:00–18:00 | Sáb: 09:00–13:00</div></div>
            </div>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:32px">
            <a href="https://wa.me/5581981547659" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            <a href="tel:+5581981547659" class="btn btn-outline"><i class="fa-solid fa-phone"></i> <?= idiomaAtual() === 'es' ? 'Llamar ahora' : 'Ligar agora' ?></a>
          </div>
          <div style="display:flex;gap:10px">
            <a href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer" class="footer-social" style="display:flex;width:38px;height:38px;background:var(--navy);border-radius:8px;align-items:center;justify-content:center;color:var(--white);font-size:16px;transition:var(--transition)" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer" class="footer-social" style="display:flex;width:38px;height:38px;background:#25D366;border-radius:8px;align-items:center;justify-content:center;color:var(--white);font-size:16px;transition:var(--transition)" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
          <div id="contact-map" style="margin-top:28px;height:220px;border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--gray-200)"></div>
        </div>
        <form class="contact-form" action="<?= e(urlComIdioma('salvar_contato.php')) ?>" method="post">
          <h3><?= e(t('contact.form_title')) ?></h3>
          <?php if ($statusEnvio === 'sucesso'): ?>
            <div class="admin-flash admin-flash-sucesso" role="status"><?= e(t('contact.success')) ?></div>
          <?php elseif ($statusEnvio === 'erro'): ?>
            <div class="admin-flash admin-flash-erro" role="alert"><?= e(t('contact.error')) ?></div>
          <?php endif; ?>
          <div class="form-row">
            <div class="form-group">
              <label for="c-name"><?= e(t('contact.name')) ?></label>
              <input type="text" id="c-name" name="nome" maxlength="150" placeholder="<?= e(t('contact.name')) ?>" required>
            </div>
            <div class="form-group">
              <label for="c-phone">Telefone / WhatsApp</label>
              <input type="tel" id="c-phone" name="telefone" maxlength="50" placeholder="+595..." required>
            </div>
          </div>
          <div class="form-group">
            <label for="c-email">E-mail</label>
            <input type="email" id="c-email" name="email" maxlength="160" placeholder="seu@email.com" required>
          </div>
          <div class="form-group">
            <label for="c-interest"><?= e(t('contact.interest')) ?></label>
            <select id="c-interest" name="interesse" required>
              <option><?= idiomaAtual() === 'es' ? 'Quiero alquilar un apartamento' : 'Quero alugar um apartamento' ?></option>
              <option><?= idiomaAtual() === 'es' ? 'Busco apartamento cerca de la universidad' : 'Procuro apartamento perto da faculdade' ?></option>
              <option><?= idiomaAtual() === 'es' ? 'Busco apartamento cerca del hospital' : 'Procuro apartamento perto de hospital' ?></option>
              <option><?= idiomaAtual() === 'es' ? 'Quiero opciones por zona y presupuesto' : 'Quero opções por região e orçamento' ?></option>
              <option><?= idiomaAtual() === 'es' ? 'Otros' : 'Outros' ?></option>
            </select>
          </div>
          <div class="form-group">
            <label for="c-msg"><?= e(t('contact.message')) ?></label>
            <textarea id="c-msg" name="mensagem" maxlength="5000" placeholder="<?= idiomaAtual() === 'es' ? 'Informe su universidad, zona, rutina y presupuesto...' : 'Informe sua faculdade, região desejada, rotina e orçamento...' ?>" required></textarea>
          </div>
          <button type="submit" class="btn-form-submit"><i class="fa-solid fa-paper-plane"></i> <?= e(t('contact.send')) ?></button>
        </form>
      </div>
    </div>
  </section>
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
