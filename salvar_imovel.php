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

$idInformado = trim((string) ($_POST['id'] ?? ''));
$id = $idInformado === '' ? null : filter_var($idInformado, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$urlRetorno = 'admin.php?aba=imoveis' . ($id ? '&acao=editar&id=' . $id : '&acao=novo');

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirMensagemFlash('erro', 'Sessão expirada. Atualize a página e tente novamente.');
    redirecionar($urlRetorno);
}

$pdo = null;
$arquivosNovos = [];
$imagemAntiga = null;

try {
    if ($idInformado !== '' && $id === false) {
        throw new InvalidArgumentException('Imóvel inválido.');
    }

    $camposObrigatorios = ['titulo', 'tipo', 'finalidade', 'preco', 'regiao', 'faculdade_proxima', 'endereco', 'status'];
    foreach ($camposObrigatorios as $campo) {
        if (trim((string) ($_POST[$campo] ?? '')) === '') {
            throw new InvalidArgumentException('Preencha todos os campos obrigatórios.');
        }
    }

    $titulo = trim((string) $_POST['titulo']);
    $tipo = (string) $_POST['tipo'];
    $finalidade = (string) $_POST['finalidade'];
    $moeda = (string) ($_POST['moeda'] ?? 'USD');
    $status = (string) $_POST['status'];

    if (mb_strlen($titulo) > 180) {
        throw new InvalidArgumentException('O título deve ter no máximo 180 caracteres.');
    }
    if (!in_array($tipo, ['Apartamento', 'Kitnet', 'Casa', 'Comercial', 'Studio'], true)
        || !in_array($finalidade, ['Aluguel', 'Venda'], true)
        || !in_array($moeda, ['USD', 'PYG', 'BRL'], true)
        || !in_array($status, ['disponivel', 'alugado', 'reservado', 'inativo'], true)) {
        throw new InvalidArgumentException('Um dos campos selecionados é inválido.');
    }

    $precoInformado = (string) $_POST['preco'];
    if (!is_numeric($precoInformado) || (float) $precoInformado < 0) {
        throw new InvalidArgumentException('Informe um preço válido.');
    }

    $numeroDecimal = static function (string $campo, float $padrao = 0): float {
        $valor = trim((string) ($_POST[$campo] ?? ''));
        if ($valor === '') {
            return $padrao;
        }
        if (!is_numeric($valor) || (float) $valor < 0) {
            throw new InvalidArgumentException('Informe valores numéricos válidos.');
        }
        return (float) $valor;
    };
    $numeroInteiro = static function (string $campo): int {
        $valor = filter_var($_POST[$campo] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($valor === false) {
            throw new InvalidArgumentException('Informe quantidades válidas.');
        }
        return (int) $valor;
    };
    $coordenada = static function (string $campo, float $minimo, float $maximo): ?float {
        $valor = trim((string) ($_POST[$campo] ?? ''));
        if ($valor === '') {
            return null;
        }
        if (!is_numeric($valor) || (float) $valor < $minimo || (float) $valor > $maximo) {
            throw new InvalidArgumentException('Informe coordenadas geográficas válidas.');
        }
        return (float) $valor;
    };

    $dados = [
        'titulo' => $titulo,
        'tipo' => $tipo,
        'finalidade' => $finalidade,
        'preco' => (float) $precoInformado,
        'moeda' => $moeda,
        'regiao' => trim((string) $_POST['regiao']),
        'faculdade_proxima' => trim((string) $_POST['faculdade_proxima']),
        'endereco' => trim((string) $_POST['endereco']),
        'area' => $numeroDecimal('area'),
        'quartos' => $numeroInteiro('quartos'),
        'banheiros' => $numeroInteiro('banheiros'),
        'vagas' => $numeroInteiro('vagas'),
        'status' => $status,
        'destaque' => ($_POST['destaque'] ?? '0') === '1' ? 1 : 0,
        'mobiliado' => ($_POST['mobiliado'] ?? '0') === '1' ? 1 : 0,
        'descricao_curta' => trim((string) ($_POST['descricao_curta'] ?? '')),
        'descricao_completa' => trim((string) ($_POST['descricao_completa'] ?? '')),
        'latitude' => $coordenada('latitude', -90, 90),
        'longitude' => $coordenada('longitude', -180, 180),
    ];

    $videosExistentesInformados = $_POST['videos_existentes'] ?? [];
    $videosNovosInformados = $_POST['videos_novos'] ?? [];
    if (!is_array($videosExistentesInformados) || !is_array($videosNovosInformados)
        || count($videosExistentesInformados) > 50 || count($videosNovosInformados) > 10) {
        throw new InvalidArgumentException('A lista de vídeos enviada é inválida.');
    }

    $videosExistentes = [];
    foreach ($videosExistentesInformados as $videoInformado) {
        if (!is_array($videoInformado)) {
            throw new InvalidArgumentException('Os dados de um vídeo são inválidos.');
        }
        $videoId = filter_var($videoInformado['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$videoId) {
            throw new InvalidArgumentException('Vídeo inválido.');
        }
        if (($videoInformado['remover'] ?? '') === '1') {
            $videosExistentes[] = ['id' => (int) $videoId, 'remover' => true];
            continue;
        }

        $video = normalizarVideoImovel(
            (string) ($videoInformado['titulo'] ?? ''),
            (string) ($videoInformado['url'] ?? '')
        );
        $videosExistentes[] = ['id' => (int) $videoId, 'remover' => false] + $video;
    }

    $videosNovos = [];
    foreach ($videosNovosInformados as $videoInformado) {
        if (!is_array($videoInformado)) {
            throw new InvalidArgumentException('Os dados de um vídeo são inválidos.');
        }
        $tituloVideo = trim((string) ($videoInformado['titulo'] ?? ''));
        $urlVideo = trim((string) ($videoInformado['url'] ?? ''));
        if ($tituloVideo === '' && $urlVideo === '') {
            continue;
        }
        $videosNovos[] = normalizarVideoImovel($tituloVideo, $urlVideo);
    }

    $pdo = conectarBanco();
    $imovelAtual = null;
    if ($id) {
        $imovelAtual = obterImovelAdmin($pdo, (int) $id);
        if ($imovelAtual === null) {
            throw new InvalidArgumentException('Imóvel não encontrado.');
        }
        $imagemAntiga = $imovelAtual['imagem_principal'];
    }

    $imagemNova = salvarImagemImovel($_FILES['imagem_principal'] ?? []);
    if ($imagemNova !== null) {
        $arquivosNovos[] = $imagemNova;
    }

    $fotosNovas = [];
    $arquivosAdicionais = normalizarListaArquivos($_FILES['fotos_adicionais'] ?? []);
    if (count($arquivosAdicionais) > 10) {
        throw new InvalidArgumentException('Envie no máximo 10 fotos adicionais por vez.');
    }
    foreach ($arquivosAdicionais as $arquivo) {
        $foto = salvarImagemImovel($arquivo);
        if ($foto !== null) {
            $fotosNovas[] = $foto;
            $arquivosNovos[] = $foto;
        }
    }

    $dados['imagem_principal'] = $imagemNova ?? $imagemAntiga;
    $pdo->beginTransaction();

    if ($id) {
        $dados['id'] = (int) $id;
        $sql = 'UPDATE imoveis SET titulo=:titulo, tipo=:tipo, finalidade=:finalidade, preco=:preco,
                    moeda=:moeda, regiao=:regiao, faculdade_proxima=:faculdade_proxima,
                    endereco=:endereco, area=:area, quartos=:quartos, banheiros=:banheiros,
                    vagas=:vagas, status=:status, destaque=:destaque, mobiliado=:mobiliado,
                    descricao_curta=:descricao_curta, descricao_completa=:descricao_completa,
                    imagem_principal=:imagem_principal, latitude=:latitude, longitude=:longitude
                WHERE id=:id';
        $pdo->prepare($sql)->execute($dados);
        $imovelId = (int) $id;
    } else {
        $sql = 'INSERT INTO imoveis
                    (titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima, endereco,
                     area, quartos, banheiros, vagas, status, destaque, mobiliado, descricao_curta,
                     descricao_completa, imagem_principal, latitude, longitude)
                VALUES
                    (:titulo, :tipo, :finalidade, :preco, :moeda, :regiao, :faculdade_proxima, :endereco,
                     :area, :quartos, :banheiros, :vagas, :status, :destaque, :mobiliado, :descricao_curta,
                     :descricao_completa, :imagem_principal, :latitude, :longitude)';
        $pdo->prepare($sql)->execute($dados);
        $imovelId = (int) $pdo->lastInsertId();
    }

    $consultaOrdem = $pdo->prepare('SELECT COALESCE(MAX(ordem), 0) FROM imovel_fotos WHERE imovel_id = :imovel_id');
    $consultaOrdem->execute(['imovel_id' => $imovelId]);
    $ordem = (int) $consultaOrdem->fetchColumn();
    $inserirFoto = $pdo->prepare('INSERT INTO imovel_fotos (imovel_id, caminho, ordem) VALUES (:imovel_id, :caminho, :ordem)');
    foreach ($fotosNovas as $foto) {
        $inserirFoto->execute(['imovel_id' => $imovelId, 'caminho' => $foto, 'ordem' => ++$ordem]);
    }

    if ($id) {
        $atualizarVideo = $pdo->prepare(
            'UPDATE imovel_videos
             SET titulo = :titulo, url = :url, tipo = :tipo
             WHERE id = :video_id AND imovel_id = :imovel_id'
        );
        $excluirVideo = $pdo->prepare(
            'DELETE FROM imovel_videos WHERE id = :video_id AND imovel_id = :imovel_id'
        );
        foreach ($videosExistentes as $video) {
            if ($video['remover']) {
                $excluirVideo->execute(['video_id' => $video['id'], 'imovel_id' => $imovelId]);
                continue;
            }
            $atualizarVideo->execute([
                'titulo' => $video['titulo'],
                'url' => $video['url'],
                'tipo' => $video['tipo'],
                'video_id' => $video['id'],
                'imovel_id' => $imovelId,
            ]);
        }
    }

    $consultaOrdemVideo = $pdo->prepare(
        'SELECT COALESCE(MAX(ordem), 0) FROM imovel_videos WHERE imovel_id = :imovel_id'
    );
    $consultaOrdemVideo->execute(['imovel_id' => $imovelId]);
    $ordemVideo = (int) $consultaOrdemVideo->fetchColumn();
    $inserirVideo = $pdo->prepare(
        'INSERT INTO imovel_videos (imovel_id, titulo, url, tipo, ordem)
         VALUES (:imovel_id, :titulo, :url, :tipo, :ordem)'
    );
    foreach ($videosNovos as $video) {
        $inserirVideo->execute([
            'imovel_id' => $imovelId,
            'titulo' => $video['titulo'],
            'url' => $video['url'],
            'tipo' => $video['tipo'],
            'ordem' => ++$ordemVideo,
        ]);
    }

    $pdo->commit();

    if ($imagemNova !== null && $imagemAntiga !== null && $imagemNova !== $imagemAntiga) {
        removerImagemLocal($imagemAntiga);
    }

    definirMensagemFlash('sucesso', $id ? 'Imóvel atualizado com sucesso.' : 'Imóvel cadastrado com sucesso.');
    redirecionar('admin.php?aba=imoveis');
} catch (InvalidArgumentException $erro) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($arquivosNovos as $arquivo) {
        removerImagemLocal($arquivo);
    }
    definirMensagemFlash('erro', $erro->getMessage());
} catch (Throwable $erro) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($arquivosNovos as $arquivo) {
        removerImagemLocal($arquivo);
    }
    error_log('Erro ao salvar imóvel: ' . $erro->getMessage());
    definirMensagemFlash('erro', 'Erro ao salvar imóvel. Tente novamente.');
}

redirecionar($urlRetorno);
