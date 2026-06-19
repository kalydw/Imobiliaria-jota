<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';

$destaques = [];
$opcoesHome = ['regiao' => [], 'faculdade_proxima' => [], 'tipo' => []];
$erroDestaques = false;
try {
    $pdo = conectarBanco();
    $destaques = listarDestaquesPublicos($pdo, 3);
    $opcoesHome = obterOpcoesCatalogo($pdo);
} catch (Throwable $erro) {
    error_log('Erro ao carregar imóveis da home: ' . $erro->getMessage());
    $erroDestaques = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Encontre apartamentos para alugar em Ciudad del Este, Paraguai. Opções próximas às principais faculdades, hospitais e regiões mais procuradas por estudantes.">
<meta name="keywords" content="apartamentos Ciudad del Este, aluguel Paraguai, apartamentos para estudantes, UCP, Universidad del Este, UNINTER, Região do Lago, Avenida São José, Plaza City">
<meta name="author" content="Jota Imóveis">
<meta property="og:title" content="Jota Imóveis - Apartamentos para Alugar em Ciudad del Este">
<meta property="og:description" content="Encontre apartamentos para estudantes em Ciudad del Este, próximos às principais faculdades, hospitais e regiões estratégicas.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://jotaimoveis.com.py">
<meta property="og:image" content="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200">
<title>Jota Imóveis | Apartamentos para Alugar em Ciudad del Este</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body data-page="home">
<!-- TOAST -->
<div class="toast" id="toast"><i class="fa-solid fa-check-circle"></i><span id="toast-msg">Mensagem enviada com sucesso!</span></div>

<!-- FLOATING WA -->
<a class="floating-wa" href="https://wa.me/595215550100?text=Olá,%20gostaria%20de%20encontrar%20um%20apartamento%20em%20Ciudad%20del%20Este!" target="_blank" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<!-- HEADER -->
<header id="header">
  <div class="container">
    <div class="header-inner">
      <a href="index.php" class="logo">
        <div class="logo-icon">J</div>
        <div class="logo-text">Jota <span>Imóveis</span></div>
      </a>
      <nav class="nav-links">
        <a href="index.php" class="active" id="nav-home">Início</a>
        <a href="catalogo.php" id="nav-catalog">Apartamentos</a>
        <a href="regioes.php">Regiões</a>
        <a href="contato.php" id="nav-contact">Contato</a>
      </nav>
      <button class="mobile-toggle" onclick="toggleMobile()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <nav class="mobile-menu" id="mobile-menu">
    <a href="index.php">Início</a>
    <a href="catalogo.php">Apartamentos</a>
    <a href="regioes.php">Regiões</a>
    <a href="contato.php">Contato</a>
  </nav>
</header>
<main id="page-home">

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-tag">Apartamentos para estudantes em Ciudad del Este</div>
      <h1 class="hero-title">Encontre seu apartamento ideal em Ciudad del Este</h1>
      <p class="hero-sub">Aluguéis próximos às principais faculdades, hospitais e regiões mais procuradas por estudantes.</p>
      <div class="hero-actions">
        <button class="btn btn-primary" onclick="showPage('catalog')"><i class="fa-solid fa-search"></i> Ver apartamentos</button>
        <a class="btn btn-outline-white" href="https://wa.me/595215550100" target="_blank"><i class="fa-brands fa-whatsapp"></i> Falar no WhatsApp</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><strong>500+</strong><span>Apartamentos disponíveis</span></div>
        <div class="hero-stat"><strong>1.200+</strong><span>Estudantes atendidos</span></div>
        <div class="hero-stat"><strong>15</strong><span>Regiões estratégicas</span></div>
        <div class="hero-stat"><strong>98%</strong><span>Atendimento via WhatsApp</span></div>
      </div>
    </div>
  </div>
  <div class="hero-scroll" onclick="scrollTo('search-section')">
    <div class="hero-scroll-line"></div>
    <span>Explore</span>
  </div>
</section>

<!-- SEARCH -->
<section id="search-section">
  <div class="container">
    <div class="search-tabs">
      <div class="search-tab active">Pesquisa</div>
    </div>
    <form class="search-form" method="get" action="catalogo.php">
      <div class="search-field">
        <label for="s-regiao">Região em Ciudad del Este</label>
        <div class="select-wrap">
          <select id="s-regiao" name="regiao">
            <option value="">Todas as regiões</option>
            <?php foreach ($opcoesHome['regiao'] as $opcao): ?><option value="<?= e($opcao) ?>"><?= e($opcao) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="search-field">
        <label for="s-faculdade">Faculdade próxima</label>
        <div class="select-wrap">
          <select id="s-faculdade" name="faculdade_proxima">
            <option value="">Todas as faculdades</option>
            <?php foreach ($opcoesHome['faculdade_proxima'] as $opcao): ?><option value="<?= e($opcao) ?>"><?= e($opcao) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="search-field">
        <label for="s-preco">Faixa de Preço</label>
        <div class="select-wrap">
          <select id="s-preco" name="faixa_preco">
            <option value="">Qualquer Preço</option>
            <option value="0-300">Até USD 300</option>
            <option value="300-500">USD 300 a 500</option>
            <option value="500-800">USD 500 a 800</option>
            <option value="800+">Acima de USD 800</option>
          </select>
        </div>
      </div>
      <div class="search-field">
        <label for="s-quartos">Quartos</label>
        <div class="select-wrap">
          <select id="s-quartos" name="quartos">
            <option value="">Qualquer</option>
            <option value="1">1+ Quarto</option>
            <option value="2">2+ Quartos</option>
            <option value="3">3+ Quartos</option>
            <option value="4">4+ Quartos</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
    </form>
  </div>
</section>

<!-- FACULTIES AND REGIONS -->
<section class="section">
  <div class="container">
    <div style="text-align:center;margin-bottom:40px">
      <div class="section-tag">Faculdades e regiões</div>
      <h2 class="section-title" style="margin:0 auto">Encontre apartamentos pela sua faculdade ou região</h2>
      <p class="section-sub" style="margin:12px auto 0">Escolha uma faculdade ou uma região de Ciudad del Este para ver opções de aluguel mais próximas da sua rotina.</p>
    </div>
    <h3 class="quick-group-title">Procurar por faculdade</h3>
    <div class="faculty-grid">
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
          <div class="value-title">UCP</div>
          <div class="value-desc">Boa escolha para quem quer ficar perto da UCP, Plaza City e hospital.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver opções perto da faculdade</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-building-columns"></i></div>
        <div>
          <div class="value-title">Universidad del Este</div>
          <div class="value-desc">Opções em pontos práticos para quem estuda na Universidad del Este.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver opções perto da faculdade</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-book-open-reader"></i></div>
        <div>
          <div class="value-title">UNINTER</div>
          <div class="value-desc">Alternativas com acesso facilitado para estudantes da UNINTER.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver opções perto da faculdade</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-location-dot"></i></div>
        <div>
          <div class="value-title">Outras faculdades</div>
          <div class="value-desc">Informe sua faculdade, rotina e orçamento para receber indicações pelo WhatsApp.</div>
          <a class="btn btn-outline" href="https://wa.me/595215550100" target="_blank">Pedir indicação no WhatsApp</a>
        </div>
      </div>
    </div>
    <h3 class="quick-group-title">Procurar por região</h3>
    <div class="faculty-grid">
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-water"></i></div>
        <div>
          <div class="value-title">Região do Lago</div>
          <div class="value-desc">Área procurada por estudantes pela localização e acesso à rotina do dia a dia.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver apartamentos na região</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-hospital"></i></div>
        <div>
          <div class="value-title">Plaza City / UCP</div>
          <div class="value-desc">Área estratégica para UCP, hospital e serviços próximos.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver apartamentos na região</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-road"></i></div>
        <div>
          <div class="value-title">Avenida São José</div>
          <div class="value-desc">Uma avenida importante para quem busca localização e facilidade de acesso.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver apartamentos na região</button>
        </div>
      </div>
      <div class="value-item faculty-card">
        <div class="value-icon"><i class="fa-solid fa-city"></i></div>
        <div>
          <div class="value-title">Centro / regiões próximas</div>
          <div class="value-desc">Boa opção para quem prioriza comércio, transporte e deslocamento rápido.</div>
          <button class="btn btn-outline" onclick="showPage('catalog')">Ver apartamentos na região</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED PROPERTIES -->
<section class="section">
  <div class="container">
    <div class="properties-header">
      <div>
        <div class="section-tag">Destaques</div>
        <h2 class="section-title">Apartamentos em Destaque</h2>
      </div>
      <button class="btn btn-outline" onclick="showPage('catalog')">Ver apartamentos <i class="fa-solid fa-arrow-right"></i></button>
    </div>
    <?php if ($erroDestaques): ?>
      <div class="catalog-empty"><p>Não foi possível carregar os destaques agora.</p></div>
    <?php elseif (!$destaques): ?>
      <div class="catalog-empty"><p>Nenhum imóvel em destaque no momento.</p></div>
    <?php else: ?>
      <div class="properties-grid" id="featured-grid-db"><?php foreach ($destaques as $imovel) echo renderizarCardImovel($imovel); ?></div>
    <?php endif; ?>
  </div>
</section>

<!-- STATS -->
<div class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-num" data-target="500">0</div>
        <div class="stat-label">Apartamentos em Carteira</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="1200">0</div>
        <div class="stat-label">Clientes Atendidos</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="350">0</div>
        <div class="stat-label">Aluguéis Orientados</div>
      </div>
      <div class="stat-item">
        <div class="stat-num" data-target="15">0</div>
        <div class="stat-label">Anos de Experiência</div>
      </div>
    </div>
  </div>
</div>

<!-- TESTIMONIALS -->
<section class="section testimonials-section">
  <div class="container">
    <div class="section-tag">Depoimentos</div>
    <h2 class="section-title">O Que Dizem Nossos Clientes</h2>
    <div class="gold-line"></div>
    <div class="testimonials-grid" id="testimonials-grid"></div>
  </div>
</section>

<!-- CTA -->
<div class="cta-banner">
  <div class="container">
    <h2>Pronto para encontrar seu apartamento em Ciudad del Este?</h2>
    <p>Informe sua faculdade, região desejada e orçamento para receber indicações de apartamentos próximos à sua rotina.</p>
    <div class="cta-buttons">
      <button class="btn btn-primary" onclick="showPage('catalog')"><i class="fa-solid fa-home"></i> Ver apartamentos</button>
      <a class="btn btn-outline-white" href="https://wa.me/595215550100" target="_blank"><i class="fa-brands fa-whatsapp"></i> Falar no WhatsApp</a>
    </div>
  </div>
</div>

</main><!-- end page-home -->
<!-- ==================== DETAIL VIEW ==================== -->
<div id="detail-view">
  <div class="container" style="padding-top:24px;padding-bottom:24px">
    <button class="btn-back" onclick="closeDetail()"><i class="fa-solid fa-arrow-left"></i> Voltar ao Catálogo</button>
  </div>
  <div id="detail-content"></div>
</div>


<!-- FOOTER -->
<footer id="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="logo" href="index.php">
          <div class="logo-icon">J</div>
          <div class="logo-text">Jota <span>Imóveis</span></div>
        </a>
        <p>Aluguel de apartamentos em Ciudad del Este para estudantes e quem busca morar perto de faculdades, hospitais e regiões estratégicas.</p>
        <div class="footer-social">
          <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
          <a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="https://wa.me/595215550100" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Navegação</h4>
        <div class="footer-links">
          <a href="index.php">Início</a>
          <a href="catalogo.php">Catálogo de Apartamentos</a>
          <a href="catalogo.php">Apartamentos</a>
          <a href="regioes.php">Regiões</a>
          <a href="contato.php">Contato</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Regiões e Perfil</h4>
        <div class="footer-links">
          <a href="catalogo.php">Apartamentos para estudantes</a>
          <a href="catalogo.php">Próximos à UCP</a>
          <a href="regioes.php">Região do Lago</a>
          <a href="regioes.php">Plaza City / UCP</a>
          <a href="regioes.php">Avenida São José</a>
          <a href="catalogo.php">Próximos à UNINTER</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Contato</h4>
        <div class="footer-contact-item"><i class="fa-solid fa-phone"></i><span>(021) 555-0100</span></div>
        <div class="footer-contact-item"><i class="fa-brands fa-whatsapp"></i><span>+595 21 555-0100</span></div>
        <div class="footer-contact-item"><i class="fa-solid fa-envelope"></i><span>contato@jotaimoveis.com.py</span></div>
        <div class="footer-contact-item"><i class="fa-solid fa-location-dot"></i><span>Ciudad del Este<br>Paraguai</span></div>
      </div>
    </div>
  </div>
  <div style="border-top:1px solid rgba(255,255,255,0.08);margin-top:0">
    <div class="container">
      <div class="footer-bottom" style="padding:20px 0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <p style="font-size:13px;color:rgba(255,255,255,0.3)">© 2024 Jota Imóveis. Todos os direitos reservados.</p>
        <div style="display:flex;gap:16px">
          <a href="#" style="color:rgba(255,255,255,0.4);font-size:13px">Política de Privacidade</a>
          <a href="#" style="color:rgba(255,255,255,0.4);font-size:13px">Termos de Uso</a>
        </div>
      </div>
    </div>
  </div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="script.js"></script>
</body>
</html>
