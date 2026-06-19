<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$imovel = null;
$fotos = [];
$erroDetalhe = false;

if ($id) {
    try {
        $pdo = conectarBanco();
        $imovel = obterImovelPublico($pdo, $id);
        if ($imovel !== null) {
            $fotos = obterFotosImovel($pdo, (int) $imovel['id']);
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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= $imovel ? e($imovel['descricao_curta'] ?: $imovel['titulo']) : 'Imóvel não encontrado' ?>">
<title><?= $imovel ? e($imovel['titulo']) . ' | Jota Imóveis' : 'Imóvel não encontrado | Jota Imóveis' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body data-page="detail">
<header id="header">
  <div class="container"><div class="header-inner">
    <a href="index.php" class="logo"><div class="logo-icon">J</div><div class="logo-text">Jota <span>Imóveis</span></div></a>
    <nav class="nav-links"><a href="index.php">Início</a><a href="catalogo.php" class="active">Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a><a href="login.php" class="nav-cta"><i class="fa-solid fa-lock" style="font-size:11px"></i> Admin</a></nav>
    <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu"><span></span><span></span><span></span></button>
  </div></div>
  <nav class="mobile-menu" id="mobile-menu"><a href="index.php">Início</a><a href="catalogo.php">Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a><a href="login.php" style="color:var(--gold)">Painel Admin</a></nav>
</header>

<main class="public-detail-page">
  <?php if (!$imovel): ?>
    <section class="section"><div class="container"><div class="catalog-empty"><i class="fa-solid fa-house-circle-xmark"></i><h1 class="section-title">Imóvel não encontrado</h1><p>Este imóvel não existe ou não está disponível para consulta.</p><a href="catalogo.php" class="btn btn-primary">Voltar ao catálogo</a></div></div></section>
  <?php else: ?>
    <div class="container public-detail-back"><a class="btn-back" href="catalogo.php"><i class="fa-solid fa-arrow-left"></i> Voltar ao catálogo</a></div>
    <div class="container">
      <div class="detail-gallery">
        <img src="<?= e($galeria[0]) ?>" alt="<?= e($imovel['titulo']) ?>" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80'">
        <?php if (count($galeria) > 1): ?><div class="gallery-right"><img src="<?= e($galeria[1]) ?>" alt="Foto do imóvel"><?php if (isset($galeria[2])): ?><img src="<?= e($galeria[2]) ?>" alt="Foto do imóvel"><?php else: ?><img src="<?= e($galeria[0]) ?>" alt="Foto do imóvel"><?php endif; ?></div><?php endif; ?>
      </div>

      <div class="detail-layout">
        <div class="detail-main">
          <div class="public-detail-badges"><span class="badge badge-navy"><?= e($imovel['tipo']) ?></span><span class="badge <?= $imovel['status'] === 'reservado' ? 'badge-gold' : 'badge-green' ?>"><?= e(rotuloStatusImovel($imovel['status'])) ?></span><?php if ((int) $imovel['destaque'] === 1): ?><span class="badge badge-gold">Destaque</span><?php endif; ?></div>
          <h1><?= e($imovel['titulo']) ?></h1>
          <div class="detail-loc"><i class="fa-solid fa-location-dot"></i><?= e($imovel['endereco']) ?> — <?= e($imovel['regiao']) ?></div>
          <div class="detail-specs-bar">
            <div class="detail-spec"><i class="fa-solid fa-bed"></i><div class="detail-spec-text"><strong><?= (int) $imovel['quartos'] ?></strong><span>Quartos</span></div></div>
            <div class="detail-spec"><i class="fa-solid fa-shower"></i><div class="detail-spec-text"><strong><?= (int) $imovel['banheiros'] ?></strong><span>Banheiros</span></div></div>
            <div class="detail-spec"><i class="fa-solid fa-car"></i><div class="detail-spec-text"><strong><?= (int) $imovel['vagas'] ?></strong><span>Vagas</span></div></div>
            <div class="detail-spec"><i class="fa-solid fa-ruler-combined"></i><div class="detail-spec-text"><strong><?= e(number_format((float) $imovel['area'], 0, ',', '.')) ?>m²</strong><span>Área</span></div></div>
          </div>

          <h2 class="detail-section-title">Sobre este imóvel</h2>
          <div class="detail-desc"><p><?= nl2br(e($imovel['descricao_completa'] ?: $imovel['descricao_curta'] ?: 'Entre em contato para saber mais sobre este imóvel.')) ?></p></div>
          <h2 class="detail-section-title">Informações</h2>
          <div class="detail-features">
            <div class="feature-item"><i class="fa-solid fa-check-circle"></i><?= e($imovel['finalidade']) ?></div>
            <div class="feature-item"><i class="fa-solid fa-check-circle"></i><?= e($imovel['faculdade_proxima']) ?></div>
            <div class="feature-item"><i class="fa-solid fa-check-circle"></i><?= (int) $imovel['mobiliado'] === 1 ? 'Mobiliado' : 'Não mobiliado' ?></div>
            <div class="feature-item"><i class="fa-solid fa-check-circle"></i><?= e(rotuloStatusImovel($imovel['status'])) ?></div>
          </div>
          <?php if ($imovel['latitude'] !== null && $imovel['longitude'] !== null): ?><h2 class="detail-section-title">Localização</h2><div id="detail-map-public" data-lat="<?= e($imovel['latitude']) ?>" data-lng="<?= e($imovel['longitude']) ?>" data-title="<?= e($imovel['titulo']) ?>"></div><?php endif; ?>
        </div>

        <aside><div class="detail-sidebar-price">
          <div class="detail-price"><?= e(formatarPreco($imovel['preco'], $imovel['moeda'])) ?></div>
          <div class="detail-price-tag">Valor de <?= e(strtolower($imovel['finalidade'])) ?> · <?= e(number_format((float) $imovel['area'], 0, ',', '.')) ?>m²</div>
          <a href="https://wa.me/595215550100?text=<?= rawurlencode('Olá, tenho interesse no imóvel: ' . $imovel['titulo']) ?>" class="btn btn-whatsapp public-detail-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> Falar pelo WhatsApp</a>
          <a href="contato.php" class="btn btn-outline public-detail-contact"><i class="fa-solid fa-envelope"></i> Solicitar contato</a>
        </div></aside>
      </div>
    </div>
  <?php endif; ?>
</main>

<footer id="site-footer"><div class="container"><div class="footer-grid"><div class="footer-brand"><a class="logo" href="index.php"><div class="logo-icon">J</div><div class="logo-text">Jota <span>Imóveis</span></div></a><p>Aluguel de apartamentos em Ciudad del Este.</p></div><div class="footer-col"><h4>Navegação</h4><div class="footer-links"><a href="index.php">Início</a><a href="catalogo.php">Apartamentos</a><a href="regioes.php">Regiões</a><a href="contato.php">Contato</a></div></div><div class="footer-col"><h4>Atendimento</h4><div class="footer-links"><a href="contato.php">Fale conosco</a><a href="https://wa.me/595215550100">WhatsApp</a></div></div><div class="footer-col"><h4>Contato</h4><div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>(021) 555-0100</span></div><div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div></div></div></div></footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="script.js"></script>
</body>
</html>
