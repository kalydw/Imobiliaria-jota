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

$idInformado = trim((string) ($_POST['id'] ?? ''));
$id = $idInformado === '' ? null : filter_var($idInformado, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$urlRetorno = 'admin.php?aba=clientes' . ($id ? '&acao=editar&id=' . $id : '&acao=novo');

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Sessão expirada. Atualize a página e tente novamente.');
    redirecionar($urlRetorno);
}

try {
    if ($idInformado !== '' && $id === false) {
        throw new InvalidArgumentException('Cliente inválido.');
    }

    $nome = trim((string) ($_POST['nome'] ?? ''));
    $telefone = trim((string) ($_POST['telefone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $documento = trim((string) ($_POST['documento'] ?? ''));
    $interesse = trim((string) ($_POST['interesse'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? ''));
    $observacoes = trim((string) ($_POST['observacoes'] ?? ''));

    if ($nome === '' || $telefone === '' || $status === '') {
        throw new InvalidArgumentException('Preencha todos os campos obrigatórios.');
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Informe um e-mail válido.');
    }
    if (!in_array($status, ['novo', 'em_atendimento', 'ativo', 'inativo'], true)) {
        throw new InvalidArgumentException('Status inválido.');
    }
    if (
        mb_strlen($nome) > 150 || mb_strlen($telefone) > 50 || mb_strlen($email) > 160
        || mb_strlen($documento) > 80 || mb_strlen($interesse) > 160
        || mb_strlen($observacoes) > 5000
    ) {
        throw new InvalidArgumentException('Um ou mais campos excedem o tamanho permitido.');
    }

    $dados = [
        'nome' => $nome,
        'telefone' => $telefone,
        'email' => $email !== '' ? $email : null,
        'documento' => $documento !== '' ? $documento : null,
        'interesse' => $interesse !== '' ? $interesse : null,
        'status' => $status,
        'observacoes' => $observacoes !== '' ? $observacoes : null,
    ];

    $pdo = conectarBanco();
    if ($id) {
        if (obterClienteAdmin($pdo, (int) $id) === null) {
            throw new InvalidArgumentException('Cliente não encontrado.');
        }

        $consulta = $pdo->prepare(
            'UPDATE clientes
             SET nome = :nome, telefone = :telefone, email = :email, documento = :documento,
                 interesse = :interesse, status = :status, observacoes = :observacoes
             WHERE id = :id'
        );
        $consulta->execute($dados + ['id' => (int) $id]);
        definirMensagemFlash('sucesso', 'Cliente atualizado com sucesso.');
    } else {
        $consulta = $pdo->prepare(
            'INSERT INTO clientes
                (nome, telefone, email, documento, interesse, status, observacoes, origem, criado_em, atualizado_em)
             VALUES
                (:nome, :telefone, :email, :documento, :interesse, :status, :observacoes, :origem, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)'
        );
        $consulta->execute($dados + ['origem' => 'admin']);
        definirMensagemFlash('sucesso', 'Cliente cadastrado com sucesso.');
    }

    redirecionar('admin.php?aba=clientes');
} catch (InvalidArgumentException $erro) {
    definirMensagemFlash('erro', $erro->getMessage());
    redirecionar($urlRetorno);
} catch (Throwable $erro) {
    error_log('Erro ao salvar cliente: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Não foi possível salvar o cliente. Tente novamente.');
    redirecionar($urlRetorno);
}
