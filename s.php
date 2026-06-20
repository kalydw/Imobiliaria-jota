<?php
declare(strict_types=1);

require_once __DIR__ . '/php/conexao.php';
require_once __DIR__ . '/php/funcoes.php';

$codigo = trim((string) ($_GET['c'] ?? ''));
if ($codigo === '' || strlen($codigo) > 80 || !preg_match('/^[a-zA-Z0-9_-]+$/', $codigo)) {
    redirecionar('catalogo.php');
}

try {
    $pdo = conectarBanco();
    $consulta = $pdo->prepare(
        'SELECT id, imovel_id FROM links_curtos WHERE codigo = :codigo LIMIT 1'
    );
    $consulta->execute(['codigo' => $codigo]);
    $link = $consulta->fetch();

    if (!$link) {
        redirecionar('catalogo.php');
    }

    $atualizar = $pdo->prepare(
        'UPDATE links_curtos
         SET cliques = cliques + 1, ultimo_acesso = CURRENT_TIMESTAMP
         WHERE id = :id'
    );
    $atualizar->execute(['id' => (int) $link['id']]);

    redirecionar('imovel.php?id=' . (int) $link['imovel_id']);
} catch (Throwable $erro) {
    error_log('Erro ao acessar link curto: ' . $erro->getMessage());
    redirecionar('catalogo.php');
}
