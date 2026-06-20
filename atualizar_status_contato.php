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
$status = (string) ($_POST['status'] ?? '');
$statusPermitidos = ['novo', 'em_atendimento', 'concluido'];

if (!$id || !in_array($status, $statusPermitidos, true)) {
    definirMensagemFlash('erro', 'Dados do contato inválidos.');
    redirecionar('admin.php?aba=relatorios');
}

try {
    $consulta = conectarBanco()->prepare('UPDATE contatos SET status = :status WHERE id = :id');
    $consulta->execute(['status' => $status, 'id' => $id]);
    definirMensagemFlash('sucesso', 'Status do contato atualizado.');
} catch (Throwable $erro) {
    error_log('Erro ao atualizar status do contato: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Não foi possível atualizar o contato.');
}

redirecionar('admin.php?aba=relatorios');
