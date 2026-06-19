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
<body data-page="contact">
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
        <a href="index.php" id="nav-home">Início</a>
        <a href="catalogo.php" id="nav-catalog">Apartamentos</a>
        <a href="regioes.php">Regiões</a>
        <a href="contato.php" class="active" id="nav-contact">Contato</a>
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
<div id="page-contact" style="padding-top:72px">
  <section class="section contact-section">
    <div class="container">
      <div style="text-align:center;margin-bottom:48px">
        <div class="section-tag">Entre em Contato</div>
        <h2 class="section-title" style="margin:0 auto">Fale com Nossa Equipe</h2>
        <p class="section-sub" style="margin:12px auto 0">Estamos prontos para ajudá-lo a encontrar apartamento perto da sua faculdade, hospital ou região desejada. Resposta em até 2 horas.</p>
      </div>
      <div class="contact-grid">
        <div class="contact-info">
          <h3>Informações de Contato</h3>
          <div class="contact-items">
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
              <div><div class="contact-item-label">Telefone</div><div class="contact-item-value">(021) 555-0100 / 555-0101</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
              <div><div class="contact-item-label">WhatsApp</div><div class="contact-item-value">+595 21 555-0100</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
              <div><div class="contact-item-label">E-mail</div><div class="contact-item-value">contato@jotaimoveis.com.py</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
              <div><div class="contact-item-label">Endereço</div><div class="contact-item-value">Ciudad del Este, Paraguai</div></div>
            </div>
            <div class="contact-item">
              <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
              <div><div class="contact-item-label">Horário</div><div class="contact-item-value">Seg–Sex: 08:00–18:00 | Sáb: 09:00–13:00</div></div>
            </div>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:32px">
            <a href="https://wa.me/595215550100" class="btn btn-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            <a href="tel:+595215550100" class="btn btn-outline"><i class="fa-solid fa-phone"></i> Ligar Agora</a>
          </div>
          <div style="display:flex;gap:10px">
            <a href="#" class="footer-social" style="display:flex;width:38px;height:38px;background:var(--navy);border-radius:8px;align-items:center;justify-content:center;color:var(--white);font-size:16px;transition:var(--transition)"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="footer-social" style="display:flex;width:38px;height:38px;background:var(--navy);border-radius:8px;align-items:center;justify-content:center;color:var(--white);font-size:16px;transition:var(--transition)"><i class="fa-brands fa-facebook"></i></a>
            <a href="#" class="footer-social" style="display:flex;width:38px;height:38px;background:var(--navy);border-radius:8px;align-items:center;justify-content:center;color:var(--white);font-size:16px;transition:var(--transition)"><i class="fa-brands fa-youtube"></i></a>
          </div>
          <div id="contact-map" style="margin-top:28px;height:220px;border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--gray-200)"></div>
        </div>
        <div class="contact-form">
          <h3>Envie sua Mensagem</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Nome Completo</label>
              <input type="text" id="c-name" placeholder="Seu nome">
            </div>
            <div class="form-group">
              <label>Telefone / WhatsApp</label>
              <input type="tel" id="c-phone" placeholder="+595...">
            </div>
          </div>
          <div class="form-group">
            <label>E-mail</label>
            <input type="email" id="c-email" placeholder="seu@email.com">
          </div>
          <div class="form-group">
            <label>Interesse</label>
            <select id="c-interest">
              <option>Quero alugar um apartamento</option>
              <option>Procuro apartamento perto da faculdade</option>
              <option>Procuro apartamento perto de hospital</option>
              <option>Quero opções por região e orçamento</option>
              <option>Outros</option>
            </select>
          </div>
          <div class="form-group">
            <label>Mensagem</label>
            <textarea id="c-msg" placeholder="Informe sua faculdade, região desejada, rotina e orçamento..."></textarea>
          </div>
          <button class="btn-form-submit" onclick="submitContact()"><i class="fa-solid fa-paper-plane"></i> Enviar Mensagem</button>
        </div>
      </div>
    </div>
  </section>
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
