<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/csrf.php';

exigirLogin();
$usuarioAdmin = usuarioLogado();

$erroDashboard = false;
try {
    $dashboard = obterDadosDashboard(conectarBanco());
} catch (Throwable $erro) {
    error_log('Erro ao carregar dashboard administrativo: ' . $erro->getMessage());
    $erroDashboard = true;
    $dashboard = [
        'contagens' => [],
        'ultimos_imoveis' => [],
        'ultimos_contatos' => [],
    ];
}

$contagens = $dashboard['contagens'];
$cardsDashboard = [
    ['valor' => $contagens['total_imoveis'] ?? 0, 'rotulo' => 'Imóveis cadastrados', 'icone' => 'fa-building'],
    ['valor' => $contagens['imoveis_disponiveis'] ?? 0, 'rotulo' => 'Disponíveis', 'icone' => 'fa-circle-check'],
    ['valor' => $contagens['imoveis_alugados'] ?? 0, 'rotulo' => 'Alugados', 'icone' => 'fa-key'],
    ['valor' => $contagens['imoveis_reservados'] ?? 0, 'rotulo' => 'Reservados', 'icone' => 'fa-clock'],
    ['valor' => $contagens['total_clientes'] ?? 0, 'rotulo' => 'Clientes / leads', 'icone' => 'fa-user-tie'],
    ['valor' => $contagens['total_contatos'] ?? 0, 'rotulo' => 'Contatos recebidos', 'icone' => 'fa-envelope'],
];

$classeStatus = static function (string $status): string {
    return match (strtolower($status)) {
        'alugado', 'inativo' => 'status-vendido',
        'reservado', 'em_atendimento' => 'status-pendente',
        default => 'status-ativo',
    };
};

$rotuloStatus = static function (string $status): string {
    return match (strtolower($status)) {
        'disponivel' => 'Disponível',
        'em_atendimento' => 'Em atendimento',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
};
$dataAtualizacaoDashboard = (new DateTimeImmutable('now', new DateTimeZone('America/Asuncion')))->format('d/m/Y');

$abaSolicitada = (string) ($_GET['aba'] ?? 'dashboard');
$abaAdmin = in_array($abaSolicitada, ['dashboard', 'imoveis', 'clientes', 'relatorios', 'configuracoes'], true) ? $abaSolicitada : 'dashboard';
$acaoImovel = in_array($_GET['acao'] ?? '', ['novo', 'editar'], true) ? $_GET['acao'] : '';
$acaoCliente = in_array($_GET['acao'] ?? '', ['novo', 'editar'], true) ? $_GET['acao'] : '';
$mensagemFlash = consumirMensagemFlash();
$filtrosImoveis = [
    'busca' => trim((string) ($_GET['busca'] ?? '')),
    'status' => trim((string) ($_GET['status'] ?? '')),
    'regiao' => trim((string) ($_GET['regiao'] ?? '')),
    'tipo' => trim((string) ($_GET['tipo'] ?? '')),
    'faculdade_proxima' => trim((string) ($_GET['faculdade_proxima'] ?? '')),
    'destaque' => (string) ($_GET['destaque'] ?? ''),
];
$imoveisAdmin = [];
$opcoesFiltros = ['regiao' => [], 'tipo' => [], 'faculdade_proxima' => []];
$imovelEdicao = null;
$fotosImovelEdicao = [];
$videosImovelEdicao = [];
$erroImoveis = false;
$contatosAdmin = [];
$erroContatos = false;
$clientesAdmin = [];
$clienteEdicao = null;
$erroClientes = false;
$imagemHeroAtual = imagemHeroPadrao();
$erroConfiguracoes = false;

if ($abaAdmin === 'imoveis') {
    try {
        $pdo = conectarBanco();
        $imoveisAdmin = listarImoveisAdmin($pdo, $filtrosImoveis);
        $opcoesFiltros = obterOpcoesFiltrosImoveis($pdo);

        if ($acaoImovel === 'editar') {
            $idEdicao = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $imovelEdicao = $idEdicao ? obterImovelAdmin($pdo, $idEdicao) : null;
            if ($imovelEdicao === null) {
                definirMensagemFlash('erro', 'Imóvel não encontrado.');
                redirecionar('admin.php?aba=imoveis');
            }
            $fotosImovelEdicao = obterFotosImovel($pdo, (int) $imovelEdicao['id']);
            $videosImovelEdicao = obterVideosImovel($pdo, (int) $imovelEdicao['id']);
        }
    } catch (Throwable $erro) {
        error_log('Erro ao carregar imóveis no painel: ' . $erro->getMessage());
        $erroImoveis = true;
    }
}

if ($abaAdmin === 'relatorios') {
    try {
        $contatosAdmin = listarContatosAdmin(conectarBanco());
    } catch (Throwable $erro) {
        error_log('Erro ao carregar contatos no painel: ' . $erro->getMessage());
        $erroContatos = true;
    }
}

if ($abaAdmin === 'clientes') {
    try {
        $pdo = conectarBanco();
        $clientesAdmin = listarClientesAdmin($pdo);

        if ($acaoCliente === 'editar') {
            $idCliente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            $clienteEdicao = $idCliente ? obterClienteAdmin($pdo, $idCliente) : null;
            if ($clienteEdicao === null) {
                definirMensagemFlash('erro', 'Cliente não encontrado.');
                redirecionar('admin.php?aba=clientes');
            }
        }
    } catch (Throwable $erro) {
        error_log('Erro ao carregar clientes no painel: ' . $erro->getMessage());
        $erroClientes = true;
    }
}

if ($abaAdmin === 'configuracoes') {
    try {
        $imagemHeroAtual = obterImagemHero(conectarBanco()) ?? $imagemHeroAtual;
    } catch (Throwable $erro) {
        error_log('Erro ao carregar configurações do painel: ' . $erro->getMessage());
        $erroConfiguracoes = true;
    }
}

$valorImovel = static function (string $campo, mixed $padrao = '') use (&$imovelEdicao): mixed {
    return $imovelEdicao[$campo] ?? $padrao;
};
$valorCliente = static function (string $campo, mixed $padrao = '') use (&$clienteEdicao): mixed {
    return $clienteEdicao[$campo] ?? $padrao;
};
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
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
<link rel="icon" type="image/png" href="assets/icons/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="admin" data-admin-initial-tab="<?= $abaAdmin === 'imoveis' ? 'imoveis-db' : 'dashboard' ?>">
<!-- TOAST -->
<div class="toast" id="toast"><i class="fa-solid fa-check-circle"></i><span id="toast-msg">Mensagem enviada com sucesso!</span></div>

<!-- FLOATING WA -->
<a class="floating-wa" href="https://wa.me/5581981547659?text=Olá,%20gostaria%20de%20encontrar%20um%20apartamento%20em%20Ciudad%20del%20Este!" target="_blank" aria-label="WhatsApp Jota Imóveis"><i class="fa-brands fa-whatsapp"></i></a>

<!-- HEADER -->
<header id="header">
  <div class="container">
    <div class="header-inner">
      <a href="index.php" class="logo">
        <span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span>
        <div class="logo-text">Jota <span>Imóveis</span></div>
      </a>
      <nav class="nav-links">
        <a href="index.php" id="nav-home">Início</a>
        <a href="catalogo.php" id="nav-catalog">Apartamentos</a>
        <a href="regioes.php">Regiões</a>
        <a href="contato.php" id="nav-contact">Contato</a>
        <a href="admin.php" class="nav-cta active" id="nav-admin"><i class="fa-solid fa-lock" style="font-size:11px"></i> Admin</a>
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
    <a href="admin.php" style="color:var(--gold)"><i class="fa-solid fa-lock"></i> Painel Admin</a>
  </nav>
</header>
<!-- ==================== ADMIN VIEW ==================== -->
<div id="admin-view">
  <div class="admin-header">
    <div class="admin-brand">
      <span class="brand-logo-mark" aria-hidden="true"><img src="assets/images/logo-dark.png" alt=""></span>
      <div class="admin-brand-copy">
        <div class="logo-text">Jota <span>Imóveis</span></div>
        <small>Painel administrativo</small>
      </div>
    </div>
    <div class="admin-user-actions">
      <span class="admin-user-name">
        <span class="admin-user-avatar"><i class="fa-solid fa-user-shield"></i></span>
        <span class="admin-user-copy"><small>Usuário logado</small><strong><?= e($usuarioAdmin['nome'] ?? '') ?></strong></span>
      </span>
      <a class="admin-header-action admin-back-link" href="index.php"><i class="fa-solid fa-arrow-left"></i> <span>Voltar ao site</span></a>
      <a class="admin-header-action admin-logout-link" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> <span>Sair</span></a>
    </div>
  </div>
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="admin-nav-label">Navegação</div>
      <nav class="admin-nav">
        <a href="admin.php" class="<?= $abaAdmin === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="admin.php?aba=imoveis" class="<?= $abaAdmin === 'imoveis' ? 'active' : '' ?>"><i class="fa-solid fa-building"></i> Imóveis</a>
        <a href="admin.php?aba=clientes" class="<?= $abaAdmin === 'clientes' ? 'active' : '' ?>"><i class="fa-solid fa-user-tie"></i> Clientes</a>
        <a href="admin.php?aba=relatorios" class="<?= $abaAdmin === 'relatorios' ? 'active' : '' ?>"><i class="fa-solid fa-chart-bar"></i> Relatórios</a>
        <a href="admin.php?aba=configuracoes" class="<?= $abaAdmin === 'configuracoes' ? 'active' : '' ?>"><i class="fa-solid fa-gear"></i> Configurações</a>
      </nav>
    </aside>
    <template id="admin-dashboard-template">
      <?php if ($abaAdmin === 'clientes'): ?>
        <div class="admin-section-heading">
          <div>
            <h2 class="admin-page-title">Gerenciar clientes</h2>
            <p class="admin-updated-at"><?= count($clientesAdmin) ?> cliente(s) cadastrado(s)</p>
          </div>
          <a href="admin.php?aba=clientes&amp;acao=novo" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Cadastrar cliente</a>
        </div>

        <?php if ($mensagemFlash): ?>
          <div class="admin-flash admin-flash-<?= e($mensagemFlash['tipo']) ?>" role="alert">
            <i class="fa-solid <?= $mensagemFlash['tipo'] === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= e($mensagemFlash['mensagem']) ?>
          </div>
        <?php endif; ?>

        <?php if ($erroClientes): ?>
          <div class="admin-data-alert"><i class="fa-solid fa-circle-exclamation"></i> Não foi possível carregar os clientes.</div>
        <?php endif; ?>

        <?php if ($acaoCliente === 'novo' || $acaoCliente === 'editar'): ?>
          <form action="salvar_cliente.php" method="post" class="contact-form admin-property-form">
            <?= campoCsrf() ?>
            <?php if ($clienteEdicao): ?><input type="hidden" name="id" value="<?= (int) $clienteEdicao['id'] ?>"><?php endif; ?>

            <div class="admin-form-heading">
              <div>
                <h3><?= $clienteEdicao ? 'Editar cliente #' . (int) $clienteEdicao['id'] : 'Cadastrar cliente' ?></h3>
                <p>Preencha os dados de contato e acompanhamento.</p>
              </div>
              <a href="admin.php?aba=clientes" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> Fechar</a>
            </div>

            <div class="form-row">
              <div class="form-group"><label for="cliente-nome">Nome *</label><input id="cliente-nome" name="nome" maxlength="150" value="<?= e($valorCliente('nome')) ?>" required></div>
              <div class="form-group"><label for="cliente-telefone">Telefone *</label><input id="cliente-telefone" name="telefone" maxlength="50" value="<?= e($valorCliente('telefone')) ?>" required></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label for="cliente-email">E-mail</label><input id="cliente-email" name="email" type="email" maxlength="160" value="<?= e($valorCliente('email')) ?>"></div>
              <div class="form-group"><label for="cliente-documento">Documento</label><input id="cliente-documento" name="documento" maxlength="80" value="<?= e($valorCliente('documento')) ?>"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label for="cliente-interesse">Interesse</label><input id="cliente-interesse" name="interesse" maxlength="160" value="<?= e($valorCliente('interesse')) ?>"></div>
              <div class="form-group"><label for="cliente-status">Status *</label><select id="cliente-status" name="status" required>
                <?php foreach (['novo' => 'Novo', 'em_atendimento' => 'Em atendimento', 'ativo' => 'Ativo', 'inativo' => 'Inativo'] as $codigo => $rotulo): ?>
                  <option value="<?= e($codigo) ?>" <?= $valorCliente('status', 'novo') === $codigo ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
              </select></div>
            </div>
            <div class="form-group"><label for="cliente-observacoes">Observações</label><textarea id="cliente-observacoes" name="observacoes" maxlength="5000"><?= e($valorCliente('observacoes')) ?></textarea></div>

            <div class="admin-form-actions">
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= $clienteEdicao ? 'Atualizar cliente' : 'Cadastrar cliente' ?></button>
              <a href="admin.php?aba=clientes" class="btn btn-outline">Cancelar</a>
            </div>
          </form>
        <?php endif; ?>

        <div class="admin-table-wrap">
          <?php if ($clientesAdmin): ?>
            <div class="admin-table-scroll">
              <table class="admin-table">
                <thead><tr><th>ID</th><th>Nome</th><th>Contato</th><th>Documento</th><th>Interesse</th><th>Status</th><th>Observações</th><th>Cadastro</th><th>Atualização</th><th>Ações</th></tr></thead>
                <tbody>
                  <?php foreach ($clientesAdmin as $cliente): ?>
                    <tr>
                      <td>#<?= (int) $cliente['id'] ?></td>
                      <td class="admin-cell-title"><?= e($cliente['nome']) ?></td>
                      <td><?= e($cliente['telefone']) ?><br><?= e($cliente['email'] ?: '-') ?></td>
                      <td><?= e($cliente['documento'] ?: '-') ?></td>
                      <td><?= e($cliente['interesse'] ?: '-') ?></td>
                      <td><span class="status-badge <?= e($classeStatus($cliente['status'])) ?>"><?= e($rotuloStatus($cliente['status'])) ?></span></td>
                      <td style="min-width:180px;white-space:normal"><?= nl2br(e($cliente['observacoes'] ?: '-')) ?></td>
                      <td><?= e(formatarDataHoraPainel($cliente['criado_em'])) ?></td>
                      <td><?= e(formatarDataHoraPainel($cliente['atualizado_em'])) ?></td>
                      <td><div class="admin-row-actions">
                        <a href="admin.php?aba=clientes&amp;acao=editar&amp;id=<?= (int) $cliente['id'] ?>" class="btn btn-ghost" aria-label="Editar <?= e($cliente['nome']) ?>"><i class="fa-solid fa-pen"></i></a>
                        <form action="excluir_cliente.php" method="post" onsubmit="return confirm('Excluir este cliente? Esta ação não pode ser desfeita.')">
                          <?= campoCsrf() ?>
                          <input type="hidden" name="id" value="<?= (int) $cliente['id'] ?>">
                          <button type="submit" class="btn btn-ghost admin-delete-button" aria-label="Excluir <?= e($cliente['nome']) ?>"><i class="fa-solid fa-trash"></i></button>
                        </form>
                      </div></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="admin-empty-state">Nenhum cliente cadastrado ainda.</p>
          <?php endif; ?>
        </div>
      <?php elseif ($abaAdmin === 'configuracoes'): ?>
        <div class="admin-section-heading">
          <div>
            <h2 class="admin-page-title">Configurações</h2>
            <p class="admin-updated-at">Imagem principal da página inicial</p>
          </div>
        </div>

        <?php if ($mensagemFlash): ?>
          <div class="admin-flash admin-flash-<?= e($mensagemFlash['tipo']) ?>" role="alert">
            <i class="fa-solid <?= $mensagemFlash['tipo'] === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= e($mensagemFlash['mensagem']) ?>
          </div>
        <?php endif; ?>

        <?php if ($erroConfiguracoes): ?>
          <div class="admin-data-alert"><i class="fa-solid fa-circle-exclamation"></i> Não foi possível carregar a imagem atual.</div>
        <?php endif; ?>

        <form action="salvar_configuracoes.php" method="post" enctype="multipart/form-data" class="contact-form admin-property-form">
          <?= campoCsrf() ?>
          <div class="admin-form-heading">
            <div>
              <h3>Imagem atual da home</h3>
            </div>
          </div>

          <div class="admin-current-image">
            <img src="<?= e($imagemHeroAtual) ?>" alt="Imagem principal atual da página inicial">
          </div>

          <div class="form-group">
            <label for="imagem-hero">Nova imagem *</label>
            <input id="imagem-hero" name="imagem_hero" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
            <small class="admin-field-help">JPG, PNG ou WEBP, até 5 MB.</small>
          </div>

          <div class="admin-form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar imagem</button>
          </div>
        </form>
      <?php elseif ($abaAdmin === 'relatorios'): ?>
        <div class="admin-section-heading">
          <div>
            <h2 class="admin-page-title">Relatórios de contatos</h2>
            <p class="admin-updated-at"><?= count($contatosAdmin) ?> contato(s) recebido(s)</p>
          </div>
        </div>

        <?php if ($mensagemFlash): ?>
          <div class="admin-flash admin-flash-<?= e($mensagemFlash['tipo']) ?>" role="alert">
            <i class="fa-solid <?= $mensagemFlash['tipo'] === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= e($mensagemFlash['mensagem']) ?>
          </div>
        <?php endif; ?>

        <?php if ($erroContatos): ?>
          <div class="admin-data-alert"><i class="fa-solid fa-circle-exclamation"></i> Não foi possível carregar os contatos.</div>
        <?php endif; ?>

        <div class="admin-table-wrap">
          <?php if ($contatosAdmin): ?>
            <div class="admin-table-scroll">
              <table class="admin-table">
                <thead><tr><th>ID</th><th>Contato</th><th>Assunto / interesse</th><th>Mensagem</th><th>Tipo</th><th>Reunião</th><th>Enviado em</th><th>Status</th><th>Ações</th></tr></thead>
                <tbody>
                  <?php foreach ($contatosAdmin as $contato): ?>
                    <tr>
                      <td>#<?= (int) $contato['id'] ?></td>
                      <td><strong><?= e($contato['nome']) ?></strong><br><?= e($contato['telefone'] ?: '-') ?><br><?= e($contato['email'] ?: '-') ?></td>
                      <td><?= e($contato['assunto'] ?: '-') ?><br><small><?= e($contato['interesse'] ?: '-') ?></small></td>
                      <td style="min-width:220px;white-space:normal"><?= nl2br(e($contato['mensagem'])) ?></td>
                      <td><?= e($contato['tipo_contato'] ?: '-') ?></td>
                      <td><?= e($contato['data_reuniao'] ? formatarDataPainel($contato['data_reuniao']) : '-') ?><br><?= e($contato['horario_reuniao'] ?: '') ?></td>
                      <td><?= e(formatarDataHoraPainel($contato['criado_em'])) ?></td>
                      <td>
                        <form action="atualizar_status_contato.php" method="post">
                          <?= campoCsrf() ?>
                          <input type="hidden" name="id" value="<?= (int) $contato['id'] ?>">
                          <select name="status" aria-label="Status do contato #<?= (int) $contato['id'] ?>">
                            <?php foreach (['novo' => 'Novo', 'em_atendimento' => 'Em atendimento', 'concluido' => 'Concluído'] as $codigo => $rotulo): ?>
                              <option value="<?= e($codigo) ?>" <?= $contato['status'] === $codigo ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                            <?php endforeach; ?>
                          </select>
                          <button type="submit" class="btn btn-ghost">Atualizar</button>
                        </form>
                      </td>
                      <td>
                        <form action="excluir_contato.php" method="post" onsubmit="return confirm('Excluir este contato? Esta ação não pode ser desfeita.')">
                          <?= campoCsrf() ?>
                          <input type="hidden" name="id" value="<?= (int) $contato['id'] ?>">
                          <button type="submit" class="btn btn-ghost admin-delete-button" aria-label="Excluir contato de <?= e($contato['nome']) ?>"><i class="fa-solid fa-trash"></i></button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="admin-empty-state">Nenhum contato recebido ainda.</p>
          <?php endif; ?>
        </div>
      <?php else: ?>
      <h2 class="admin-page-title">Visão Geral</h2>
      <p class="admin-updated-at">Atualizado em <?= e($dataAtualizacaoDashboard) ?></p>

      <?php if ($erroDashboard): ?>
        <div class="admin-data-alert"><i class="fa-solid fa-circle-exclamation"></i> Não foi possível carregar os dados do dashboard.</div>
      <?php endif; ?>

      <div class="admin-stats-grid">
        <?php foreach ($cardsDashboard as $card): ?>
          <div class="admin-stat-card">
            <div class="num"><?= (int) $card['valor'] ?></div>
            <div class="lbl"><?= e($card['rotulo']) ?></div>
            <div class="chg"><i class="fa-solid <?= e($card['icone']) ?>"></i> dados do banco</div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="admin-table-wrap admin-dashboard-section">
        <div class="admin-table-head"><h3>Últimos imóveis cadastrados</h3></div>
        <?php if ($dashboard['ultimos_imoveis']): ?>
          <div class="admin-table-scroll">
            <table class="admin-table">
              <thead><tr><th>Código</th><th>Título</th><th>Região</th><th>Preço</th><th>Status</th><th>Cadastro</th><th>Ação</th></tr></thead>
              <tbody>
                <?php foreach ($dashboard['ultimos_imoveis'] as $imovel): ?>
                  <tr>
                    <td>#<?= (int) $imovel['id'] ?></td>
                    <td class="admin-cell-title"><?= e($imovel['titulo']) ?></td>
                    <td><?= e($imovel['regiao']) ?></td>
                    <td><?= e(formatarPreco($imovel['preco'], $imovel['moeda'])) ?></td>
                    <td><span class="status-badge <?= e($classeStatus($imovel['status'])) ?>"><?= e($rotuloStatus($imovel['status'])) ?></span></td>
                    <td><?= e(formatarDataPainel($imovel['criado_em'])) ?></td>
                    <td><a href="imovel.php?id=<?= (int) $imovel['id'] ?>" class="btn btn-ghost admin-view-button" aria-label="Visualizar <?= e($imovel['titulo']) ?>"><i class="fa-solid fa-eye"></i></a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="admin-empty-state">Nenhum imóvel cadastrado ainda.</p>
        <?php endif; ?>
      </div>

      <div class="admin-table-wrap admin-dashboard-section">
        <div class="admin-table-head"><h3>Últimos contatos recebidos</h3></div>
        <?php if ($dashboard['ultimos_contatos']): ?>
          <div class="admin-table-scroll">
            <table class="admin-table">
              <thead><tr><th>Nome</th><th>Telefone</th><th>E-mail</th><th>Status</th><th>Cadastro</th></tr></thead>
              <tbody>
                <?php foreach ($dashboard['ultimos_contatos'] as $contato): ?>
                  <tr>
                    <td class="admin-cell-title"><?= e($contato['nome']) ?></td>
                    <td><?= e($contato['telefone'] ?: '-') ?></td>
                    <td><?= e($contato['email'] ?: '-') ?></td>
                    <td><span class="status-badge <?= e($classeStatus($contato['status'])) ?>"><?= e($rotuloStatus($contato['status'])) ?></span></td>
                    <td><?= e(formatarDataPainel($contato['criado_em'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="admin-empty-state">Nenhum contato recebido ainda.</p>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </template>
    <template id="admin-imoveis-template">
      <div class="admin-section-heading">
        <div>
          <h2 class="admin-page-title">Gerenciar Imóveis</h2>
          <p class="admin-updated-at"><?= count($imoveisAdmin) ?> resultado(s) encontrado(s)</p>
        </div>
        <a href="admin.php?aba=imoveis&amp;acao=novo" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Cadastrar imóvel</a>
      </div>

      <?php if ($mensagemFlash): ?>
        <div class="admin-flash admin-flash-<?= e($mensagemFlash['tipo']) ?>" role="alert">
          <i class="fa-solid <?= $mensagemFlash['tipo'] === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
          <?= e($mensagemFlash['mensagem']) ?>
        </div>
      <?php endif; ?>

      <?php if ($erroImoveis): ?>
        <div class="admin-data-alert"><i class="fa-solid fa-circle-exclamation"></i> Não foi possível carregar os imóveis.</div>
      <?php endif; ?>

      <?php if ($acaoImovel === 'novo' || $acaoImovel === 'editar'): ?>
        <form action="salvar_imovel.php" method="post" enctype="multipart/form-data" class="contact-form admin-property-form">
          <?= campoCsrf() ?>
          <?php if ($imovelEdicao): ?><input type="hidden" name="id" value="<?= (int) $imovelEdicao['id'] ?>"><?php endif; ?>

          <div class="admin-form-heading">
            <div>
              <h3><?= $imovelEdicao ? 'Editar imóvel #' . (int) $imovelEdicao['id'] : 'Cadastrar imóvel' ?></h3>
              <p>Preencha os dados principais e as imagens do imóvel.</p>
            </div>
            <a href="admin.php?aba=imoveis" class="btn btn-ghost"><i class="fa-solid fa-xmark"></i> Fechar</a>
          </div>

          <div class="form-row">
            <div class="form-group"><label for="titulo">Título *</label><input id="titulo" name="titulo" maxlength="180" value="<?= e($valorImovel('titulo')) ?>" required></div>
            <div class="form-group"><label for="endereco">Endereço *</label><input id="endereco" name="endereco" maxlength="255" value="<?= e($valorImovel('endereco')) ?>" required></div>
          </div>
          <div class="admin-form-grid-4">
            <div class="form-group"><label for="tipo">Tipo *</label><select id="tipo" name="tipo" required>
              <?php foreach (['Apartamento', 'Kitnet', 'Casa', 'Comercial', 'Studio'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $valorImovel('tipo', 'Apartamento') === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group"><label for="finalidade">Finalidade *</label><select id="finalidade" name="finalidade" required>
              <?php foreach (['Aluguel', 'Venda'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $valorImovel('finalidade', 'Aluguel') === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group"><label for="preco">Preço *</label><input id="preco" name="preco" type="number" min="0" step="0.01" value="<?= e($valorImovel('preco', '0.00')) ?>" required></div>
            <div class="form-group"><label for="moeda">Moeda *</label><select id="moeda" name="moeda" required>
              <?php foreach (['USD' => 'USD', 'PYG' => 'Gs.', 'BRL' => 'R$'] as $codigo => $nome): ?><option value="<?= e($codigo) ?>" <?= $valorImovel('moeda', 'USD') === $codigo ? 'selected' : '' ?>><?= e($nome) ?></option><?php endforeach; ?>
            </select></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label for="regiao">Região *</label><input id="regiao" name="regiao" maxlength="120" value="<?= e($valorImovel('regiao')) ?>" required></div>
            <div class="form-group"><label for="faculdade_proxima">Faculdade próxima *</label><input id="faculdade_proxima" name="faculdade_proxima" maxlength="120" value="<?= e($valorImovel('faculdade_proxima')) ?>" required></div>
          </div>
          <div class="admin-form-grid-4">
            <div class="form-group"><label for="area">Área (m²)</label><input id="area" name="area" type="number" min="0" step="0.01" value="<?= e($valorImovel('area', 0)) ?>"></div>
            <div class="form-group"><label for="quartos">Quartos</label><input id="quartos" name="quartos" type="number" min="0" value="<?= e($valorImovel('quartos', 0)) ?>"></div>
            <div class="form-group"><label for="banheiros">Banheiros</label><input id="banheiros" name="banheiros" type="number" min="0" value="<?= e($valorImovel('banheiros', 0)) ?>"></div>
            <div class="form-group"><label for="vagas">Vagas</label><input id="vagas" name="vagas" type="number" min="0" value="<?= e($valorImovel('vagas', 0)) ?>"></div>
          </div>
          <div class="admin-form-grid-4">
            <div class="form-group"><label for="status">Status *</label><select id="status" name="status" required>
              <?php foreach (['disponivel' => 'Disponível', 'alugado' => 'Alugado', 'reservado' => 'Reservado', 'inativo' => 'Inativo'] as $codigo => $nome): ?><option value="<?= e($codigo) ?>" <?= $valorImovel('status', 'disponivel') === $codigo ? 'selected' : '' ?>><?= e($nome) ?></option><?php endforeach; ?>
            </select></div>
            <div class="form-group"><label for="destaque">Destaque</label><select id="destaque" name="destaque"><option value="0">Não</option><option value="1" <?= (int) $valorImovel('destaque', 0) === 1 ? 'selected' : '' ?>>Sim</option></select></div>
            <div class="form-group"><label for="mobiliado">Mobiliado</label><select id="mobiliado" name="mobiliado"><option value="0">Não</option><option value="1" <?= (int) $valorImovel('mobiliado', 0) === 1 ? 'selected' : '' ?>>Sim</option></select></div>
            <div class="form-group"><label for="imagem_principal">Imagem principal</label><input id="imagem_principal" name="imagem_principal" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label for="descricao_curta">Descrição curta</label><textarea id="descricao_curta" name="descricao_curta" maxlength="1000"><?= e($valorImovel('descricao_curta')) ?></textarea></div>
            <div class="form-group"><label for="descricao_completa">Descrição completa</label><textarea id="descricao_completa" name="descricao_completa"><?= e($valorImovel('descricao_completa')) ?></textarea></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label for="latitude">Latitude</label><input id="latitude" name="latitude" type="number" step="any" value="<?= e($valorImovel('latitude')) ?>"></div>
            <div class="form-group"><label for="longitude">Longitude</label><input id="longitude" name="longitude" type="number" step="any" value="<?= e($valorImovel('longitude')) ?>"></div>
          </div>
          <div class="form-group"><label for="fotos_adicionais">Fotos adicionais</label><input id="fotos_adicionais" name="fotos_adicionais[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="admin-field-help">JPG, PNG ou WEBP, até 5 MB por arquivo.</small></div>

          <?php if ($imovelEdicao && $valorImovel('imagem_principal')): ?>
            <div class="admin-current-image"><span>Imagem principal atual</span><img src="<?= e($valorImovel('imagem_principal')) ?>" alt="Imagem principal atual"></div>
          <?php endif; ?>

          <section class="admin-video-section">
            <div class="admin-table-head">
              <div><h3>Vídeos do imóvel</h3><small class="admin-field-help">Adicione links do YouTube, Instagram, TikTok, Google Drive ou outra URL de vídeo.</small></div>
            </div>

            <?php if ($videosImovelEdicao): ?>
              <div class="admin-video-existing-list">
                <?php foreach ($videosImovelEdicao as $video): ?>
                  <div class="admin-video-row existing">
                    <input type="hidden" name="videos_existentes[<?= (int) $video['id'] ?>][id]" value="<?= (int) $video['id'] ?>">
                    <div class="form-group"><label for="video-titulo-<?= (int) $video['id'] ?>">Título</label><input id="video-titulo-<?= (int) $video['id'] ?>" name="videos_existentes[<?= (int) $video['id'] ?>][titulo]" maxlength="160" value="<?= e($video['titulo']) ?>"></div>
                    <div class="form-group admin-video-url"><label for="video-url-<?= (int) $video['id'] ?>">URL</label><input id="video-url-<?= (int) $video['id'] ?>" name="videos_existentes[<?= (int) $video['id'] ?>][url]" type="url" maxlength="2048" value="<?= e($video['url']) ?>"></div>
                    <label class="admin-video-remove"><input type="checkbox" name="videos_existentes[<?= (int) $video['id'] ?>][remover]" value="1"> Remover</label>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="admin-video-new-list">
              <?php for ($indiceVideo = 0; $indiceVideo < 3; $indiceVideo++): ?>
                <div class="admin-video-row">
                  <div class="form-group"><label for="novo-video-titulo-<?= $indiceVideo ?>">Título <?= $indiceVideo + 1 ?></label><input id="novo-video-titulo-<?= $indiceVideo ?>" name="videos_novos[<?= $indiceVideo ?>][titulo]" maxlength="160" placeholder="Ex.: Tour pelo apartamento"></div>
                  <div class="form-group admin-video-url"><label for="novo-video-url-<?= $indiceVideo ?>">URL do vídeo</label><input id="novo-video-url-<?= $indiceVideo ?>" name="videos_novos[<?= $indiceVideo ?>][url]" type="url" maxlength="2048" placeholder="https://..."></div>
                </div>
              <?php endfor; ?>
            </div>
          </section>

          <div class="admin-form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> <?= $imovelEdicao ? 'Atualizar imóvel' : 'Cadastrar imóvel' ?></button>
            <a href="admin.php?aba=imoveis" class="btn btn-outline">Cancelar</a>
          </div>
        </form>

        <?php if ($imovelEdicao && $fotosImovelEdicao): ?>
          <div class="admin-table-wrap admin-existing-photos">
            <div class="admin-table-head"><h3>Fotos adicionais atuais</h3></div>
            <div class="admin-photo-grid">
              <?php foreach ($fotosImovelEdicao as $foto): ?>
                <div class="admin-photo-item">
                  <img src="<?= e($foto['caminho']) ?>" alt="Foto adicional do imóvel">
                  <form action="excluir_foto_imovel.php" method="post" onsubmit="return confirm('Excluir esta foto?')">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="foto_id" value="<?= (int) $foto['id'] ?>">
                    <input type="hidden" name="imovel_id" value="<?= (int) $imovelEdicao['id'] ?>">
                    <button type="submit" class="btn admin-delete-photo"><i class="fa-solid fa-trash"></i> Excluir foto</button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <form method="get" action="admin.php" class="admin-filters">
        <input type="hidden" name="aba" value="imoveis">
        <div class="form-group admin-filter-search"><label for="filtro-busca">Buscar</label><input id="filtro-busca" name="busca" value="<?= e($filtrosImoveis['busca']) ?>" placeholder="Título ou endereço"></div>
        <div class="form-group"><label for="filtro-status">Status</label><select id="filtro-status" name="status"><option value="">Todos</option><?php foreach (['disponivel' => 'Disponível', 'alugado' => 'Alugado', 'reservado' => 'Reservado', 'inativo' => 'Inativo'] as $codigo => $nome): ?><option value="<?= e($codigo) ?>" <?= $filtrosImoveis['status'] === $codigo ? 'selected' : '' ?>><?= e($nome) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="filtro-regiao">Região</label><select id="filtro-regiao" name="regiao"><option value="">Todas</option><?php foreach ($opcoesFiltros['regiao'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtrosImoveis['regiao'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="filtro-tipo">Tipo</label><select id="filtro-tipo" name="tipo"><option value="">Todos</option><?php foreach ($opcoesFiltros['tipo'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtrosImoveis['tipo'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="filtro-faculdade">Faculdade</label><select id="filtro-faculdade" name="faculdade_proxima"><option value="">Todas</option><?php foreach ($opcoesFiltros['faculdade_proxima'] as $opcao): ?><option value="<?= e($opcao) ?>" <?= $filtrosImoveis['faculdade_proxima'] === $opcao ? 'selected' : '' ?>><?= e($opcao) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label for="filtro-destaque">Destaque</label><select id="filtro-destaque" name="destaque"><option value="">Todos</option><option value="1" <?= $filtrosImoveis['destaque'] === '1' ? 'selected' : '' ?>>Sim</option><option value="0" <?= $filtrosImoveis['destaque'] === '0' ? 'selected' : '' ?>>Não</option></select></div>
        <div class="admin-filter-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button><a href="admin.php?aba=imoveis" class="btn btn-ghost">Limpar</a></div>
      </form>

      <div class="admin-table-wrap">
        <?php if ($imoveisAdmin): ?>
          <div class="admin-table-scroll">
            <table class="admin-table admin-properties-table">
              <thead><tr><th>Código</th><th>Imagem</th><th>Título</th><th>Região</th><th>Tipo</th><th>Finalidade</th><th>Preço</th><th>Status</th><th>Destaque</th><th>Cadastro</th><th>Ações</th></tr></thead>
              <tbody>
                <?php foreach ($imoveisAdmin as $imovel): ?>
                  <tr>
                    <td>#<?= (int) $imovel['id'] ?></td>
                    <td><?php if ($imovel['imagem_principal']): ?><img class="admin-property-thumb" src="<?= e($imovel['imagem_principal']) ?>" alt=""><?php else: ?><span class="admin-property-placeholder"><i class="fa-solid fa-image"></i></span><?php endif; ?></td>
                    <td class="admin-cell-title" title="<?= e($imovel['titulo']) ?>"><?= e($imovel['titulo']) ?></td>
                    <td><?= e($imovel['regiao']) ?></td>
                    <td><?= e($imovel['tipo']) ?></td>
                    <td><?= e($imovel['finalidade']) ?></td>
                    <td><?= e(formatarPreco($imovel['preco'], $imovel['moeda'])) ?></td>
                    <td><span class="status-badge <?= e($classeStatus($imovel['status'])) ?>"><?= e($rotuloStatus($imovel['status'])) ?></span></td>
                    <td><?= (int) $imovel['destaque'] === 1 ? 'Sim' : 'Não' ?></td>
                    <td><?= e(formatarDataPainel($imovel['criado_em'])) ?></td>
                    <td><div class="admin-row-actions">
                      <a href="admin.php?aba=imoveis&amp;acao=editar&amp;id=<?= (int) $imovel['id'] ?>" class="btn btn-ghost" aria-label="Editar <?= e($imovel['titulo']) ?>"><i class="fa-solid fa-pen"></i></a>
                      <a href="imovel.php?id=<?= (int) $imovel['id'] ?>" class="btn btn-ghost admin-view-button" aria-label="Visualizar <?= e($imovel['titulo']) ?>"><i class="fa-solid fa-eye"></i></a>
                      <form action="excluir_imovel.php" method="post" onsubmit="return confirm('Excluir este imóvel? Esta ação não pode ser desfeita.')">
                        <?= campoCsrf() ?><input type="hidden" name="id" value="<?= (int) $imovel['id'] ?>">
                        <button type="submit" class="btn btn-ghost admin-delete-button" aria-label="Excluir <?= e($imovel['titulo']) ?>"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </div></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="admin-empty-state">Nenhum imóvel encontrado.</p>
        <?php endif; ?>
      </div>
    </template>
    <div class="admin-content" id="admin-content"></div>
  </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
