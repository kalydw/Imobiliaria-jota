<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/csrf.php';
require_once __DIR__ . '/php/funcoes.php';

exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Sessão expirada. Atualize a página e tente novamente.');
    redirecionar('admin.php?aba=clientes');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    definirMensagemFlash('erro', 'Cliente inválido.');
    redirecionar('admin.php?aba=clientes');
}

try {
    $consulta = conectarBanco()->prepare('DELETE FROM clientes WHERE id = :id');
    $consulta->execute(['id' => $id]);

    if ($consulta->rowCount() === 0) {
        throw new InvalidArgumentException('Cliente não encontrado.');
    }

    definirMensagemFlash('sucesso', 'Cliente excluído com sucesso.');
} catch (InvalidArgumentException $erro) {
    definirMensagemFlash('erro', $erro->getMessage());
} catch (Throwable $erro) {
    error_log('Erro ao excluir cliente: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Não foi possível excluir o cliente. Tente novamente.');
}

redirecionar('admin.php?aba=clientes');
