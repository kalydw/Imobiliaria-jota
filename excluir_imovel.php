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
    redirecionar('admin.php?aba=imoveis');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    definirMensagemFlash('erro', 'Imóvel inválido.');
    redirecionar('admin.php?aba=imoveis');
}

$pdo = null;
try {
    $pdo = conectarBanco();
    $pdo->beginTransaction();

    $consultaImovel = $pdo->prepare('SELECT imagem_principal FROM imoveis WHERE id = :id FOR UPDATE');
    $consultaImovel->execute(['id' => $id]);
    $imagemPrincipal = $consultaImovel->fetchColumn();
    if ($imagemPrincipal === false) {
        throw new InvalidArgumentException('Imóvel não encontrado.');
    }

    $consultaFotos = $pdo->prepare('SELECT caminho FROM imovel_fotos WHERE imovel_id = :imovel_id');
    $consultaFotos->execute(['imovel_id' => $id]);
    $fotos = $consultaFotos->fetchAll(PDO::FETCH_COLUMN);

    $exclusao = $pdo->prepare('DELETE FROM imoveis WHERE id = :id');
    $exclusao->execute(['id' => $id]);
    $pdo->commit();

    removerImagemLocal(is_string($imagemPrincipal) ? $imagemPrincipal : null);
    foreach ($fotos as $foto) {
        removerImagemLocal($foto);
    }

    definirMensagemFlash('sucesso', 'Imóvel excluído com sucesso.');
} catch (InvalidArgumentException $erro) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    definirMensagemFlash('erro', $erro->getMessage());
} catch (Throwable $erro) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erro ao excluir imóvel: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Erro ao excluir imóvel. Tente novamente.');
}

redirecionar('admin.php?aba=imoveis');
