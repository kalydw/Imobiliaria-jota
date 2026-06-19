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

$imovelId = filter_var($_POST['imovel_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$fotoId = filter_var($_POST['foto_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$urlRetorno = 'admin.php?aba=imoveis' . ($imovelId ? '&acao=editar&id=' . $imovelId : '');

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Sessão expirada. Atualize a página e tente novamente.');
    redirecionar($urlRetorno);
}
if (!$imovelId || !$fotoId) {
    definirMensagemFlash('erro', 'Foto inválida.');
    redirecionar($urlRetorno);
}

try {
    $pdo = conectarBanco();
    $consulta = $pdo->prepare('SELECT caminho FROM imovel_fotos WHERE id = :id AND imovel_id = :imovel_id');
    $consulta->execute(['id' => $fotoId, 'imovel_id' => $imovelId]);
    $caminho = $consulta->fetchColumn();
    if ($caminho === false) {
        throw new InvalidArgumentException('Foto não encontrada.');
    }

    $exclusao = $pdo->prepare('DELETE FROM imovel_fotos WHERE id = :id AND imovel_id = :imovel_id');
    $exclusao->execute(['id' => $fotoId, 'imovel_id' => $imovelId]);
    removerImagemLocal((string) $caminho);
    definirMensagemFlash('sucesso', 'Foto excluída com sucesso.');
} catch (InvalidArgumentException $erro) {
    definirMensagemFlash('erro', $erro->getMessage());
} catch (Throwable $erro) {
    error_log('Erro ao excluir foto do imóvel: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Erro ao excluir a foto. Tente novamente.');
}

redirecionar($urlRetorno);
