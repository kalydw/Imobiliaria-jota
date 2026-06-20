<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('contato.php');
}

$nome = trim((string) ($_POST['nome'] ?? ''));
$telefone = trim((string) ($_POST['telefone'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$interesse = trim((string) ($_POST['interesse'] ?? ''));
$mensagem = trim((string) ($_POST['mensagem'] ?? ''));

if (
    $nome === '' || $telefone === '' || $email === '' || $interesse === '' || $mensagem === ''
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || mb_strlen($nome) > 150 || mb_strlen($telefone) > 50
    || mb_strlen($email) > 160 || mb_strlen($interesse) > 255
    || mb_strlen($mensagem) > 5000
) {
    redirecionar('contato.php?envio=erro');
}

try {
    $consulta = conectarBanco()->prepare(
        'INSERT INTO contatos
            (nome, telefone, email, assunto, mensagem, interesse, tipo_contato, status, criado_em)
         VALUES
            (:nome, :telefone, :email, :assunto, :mensagem, :interesse, :tipo_contato, :status, CURRENT_TIMESTAMP)'
    );
    $consulta->execute([
        'nome' => $nome,
        'telefone' => $telefone,
        'email' => $email,
        'assunto' => 'Contato pelo site',
        'mensagem' => $mensagem,
        'interesse' => $interesse,
        'tipo_contato' => 'site',
        'status' => 'novo',
    ]);

    redirecionar('contato.php?envio=sucesso');
} catch (Throwable $erro) {
    error_log('Erro ao salvar contato: ' . $erro->getMessage());
    redirecionar('contato.php?envio=erro');
}
