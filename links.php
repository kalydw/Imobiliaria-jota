<?php
declare(strict_types=1);

require_once __DIR__ . '/php/lang.php';
require_once __DIR__ . '/php/funcoes.php';

$mensagemWhatsApp = idiomaAtual() === 'es'
    ? 'Hola, llegué por el sitio de Jota Imóveis y quiero más información.'
    : 'Olá, vim pelo site da Jota Imóveis e quero mais informações.';
$urlCanonica = urlSeoPublica('links');
$imagemSocial = urlAbsolutaSite('assets/images/logo-dark.png');
?>
<!DOCTYPE html>
<html lang="<?= e(idiomaHtml()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>try{document.documentElement.dataset.theme=localStorage.getItem('jota-theme')||((window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
  <title><?= e(t('links.title')) ?></title>
  <meta name="description" content="<?= e(t('links.description')) ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="<?= e(t('links.title')) ?>">
  <meta property="og:description" content="<?= e(t('links.description')) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($urlCanonica) ?>">
  <meta property="og:image" content="<?= e($imagemSocial) ?>">
  <meta property="og:image:alt" content="Logo da JOTA Imóveis">
  <meta property="og:site_name" content="JOTA Imóveis">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e(t('links.title')) ?>">
  <meta name="twitter:description" content="<?= e(t('links.description')) ?>">
  <meta name="twitter:image" content="<?= e($imagemSocial) ?>">
  <link rel="canonical" href="<?= e($urlCanonica) ?>">
  <link rel="alternate" hreflang="pt-BR" href="<?= e(urlSeoPublica('links', 'pt')) ?>">
  <link rel="alternate" hreflang="es" href="<?= e(urlSeoPublica('links', 'es')) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e(urlSeoPublica('links', 'pt')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="icon" type="image/png" href="assets/icons/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="links-page" data-page="links">
  <main class="links-shell">
    <section class="links-card" aria-labelledby="links-title">
      <nav class="links-language" aria-label="Idioma">
        <a href="<?= e(urlTrocarIdioma('pt')) ?>" class="<?= idiomaAtual() === 'pt' ? 'active' : '' ?>" lang="pt-BR">PT-BR</a>
        <span aria-hidden="true">|</span>
        <a href="<?= e(urlTrocarIdioma('es')) ?>" class="<?= idiomaAtual() === 'es' ? 'active' : '' ?>" lang="es">ES</a>
      </nav>
      <div class="links-brand">
        <img class="links-brand-logo links-brand-logo-light" src="assets/images/logo-light.png" width="1254" height="1254" alt="Logo da JOTA Imóveis">
        <img class="links-brand-logo links-brand-logo-dark" src="assets/images/logo-dark.png" width="1254" height="1254" alt="Logo da JOTA Imóveis">
      </div>
      <p class="links-eyebrow"><?= e(t('links.official')) ?></p>
      <h1 id="links-title">Jota Imóveis</h1>
      <p class="links-subtitle"><?= e(t('links.subtitle')) ?></p>
      <p class="links-intro"><?= e(t('links.intro')) ?></p>

      <nav class="links-actions" aria-label="Links da Jota Imóveis">
        <a class="links-action" href="<?= e(urlComIdioma('index.php')) ?>"><i class="fa-solid fa-globe" aria-hidden="true"></i><span><?= e(t('links.website')) ?></span><i class="fa-solid fa-arrow-up-right-from-square links-action-arrow" aria-hidden="true"></i></a>
        <a class="links-action links-action-whatsapp" href="https://wa.me/5581981547659" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span><?= e(t('links.whatsapp')) ?></span><i class="fa-solid fa-arrow-up-right-from-square links-action-arrow" aria-hidden="true"></i></a>
        <a class="links-action" href="https://www.instagram.com/imoveisjotacde/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i><span><?= e(t('links.instagram')) ?></span><i class="fa-solid fa-arrow-up-right-from-square links-action-arrow" aria-hidden="true"></i></a>
        <a class="links-action" href="<?= e(urlComIdioma('catalogo.php')) ?>"><i class="fa-solid fa-building" aria-hidden="true"></i><span><?= e(t('links.properties')) ?></span><i class="fa-solid fa-chevron-right links-action-arrow" aria-hidden="true"></i></a>
        <a class="links-action links-action-gold" href="https://wa.me/5581981547659?text=<?= e(rawurlencode($mensagemWhatsApp)) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-comments" aria-hidden="true"></i><span><?= e(t('links.service')) ?></span><i class="fa-solid fa-arrow-up-right-from-square links-action-arrow" aria-hidden="true"></i></a>
      </nav>

      <div class="links-footer">Jota Imóveis <span aria-hidden="true">•</span> Ciudad del Este</div>
      <span class="developer-credit links-developer-credit">Desenvolvido por <a href="https://kalyd-dev.vercel.app/" target="_blank" rel="noopener noreferrer">Kalyd.dev</a></span>
    </section>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>
