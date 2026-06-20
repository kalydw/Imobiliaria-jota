<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/funcoes.php';
require_once __DIR__ . '/php/csrf.php';

exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Requisição inválida. Tente novamente.');
    redirecionar('admin.php?aba=relatorios');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    definirMensagemFlash('erro', 'Contato inválido.');
    redirecionar('admin.php?aba=relatorios');
}

try {
    $consulta = conectarBanco()->prepare('DELETE FROM contatos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    definirMensagemFlash('sucesso', 'Contato excluído com sucesso.');
} catch (Throwable $erro) {
    error_log('Erro ao excluir contato: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Não foi possível excluir o contato.');
}

redirecionar('admin.php?aba=relatorios');
