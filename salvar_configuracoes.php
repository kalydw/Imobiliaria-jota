<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/csrf.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/upload.php';

exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Sessão expirada. Atualize a página e tente novamente.');
    redirecionar('admin.php?aba=configuracoes');
}

$novaImagem = null;
try {
    $novaImagem = salvarImagemHero($_FILES['imagem_hero'] ?? []);
    if ($novaImagem === null) {
        throw new InvalidArgumentException('Selecione uma imagem para enviar.');
    }

    $pdo = conectarBanco();
    $consultaAtual = $pdo->prepare(
        'SELECT id, imagem_hero FROM configuracoes ORDER BY id ASC LIMIT 1'
    );
    $consultaAtual->execute();
    $configuracao = $consultaAtual->fetch();
    $imagemAntiga = is_array($configuracao) ? ($configuracao['imagem_hero'] ?? null) : null;

    if ($configuracao) {
        $atualizacao = $pdo->prepare(
            'UPDATE configuracoes SET imagem_hero = :imagem_hero WHERE id = :id'
        );
        $atualizacao->execute([
            'imagem_hero' => $novaImagem,
            'id' => (int) $configuracao['id'],
        ]);
    } else {
        $insercao = $pdo->prepare(
            'INSERT INTO configuracoes (nome_site, imagem_hero) VALUES (:nome_site, :imagem_hero)'
        );
        $insercao->execute([
            'nome_site' => 'Jota Imóveis',
            'imagem_hero' => $novaImagem,
        ]);
    }

    removerImagemHero(is_string($imagemAntiga) ? $imagemAntiga : null);
    definirMensagemFlash('sucesso', 'Imagem principal da home atualizada com sucesso.');
} catch (InvalidArgumentException $erro) {
    if ($novaImagem !== null) {
        removerImagemHero($novaImagem);
    }
    definirMensagemFlash('erro', $erro->getMessage());
} catch (Throwable $erro) {
    if ($novaImagem !== null) {
        removerImagemHero($novaImagem);
    }
    error_log('Erro ao atualizar imagem hero: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Não foi possível atualizar a imagem. Tente novamente.');
}

redirecionar('admin.php?aba=configuracoes');
