<?php
require_once '../utils/json_helper.php';
require_once '../utils/pontuacao.php';

$dados_torneio = ler_json('../data/rodadas.json');
$participantes = ler_json('../data/participantes.json');
$ranking = calcular_classificacao($dados_torneio, $participantes);

// Verifica se todas as rodadas foram concluídas para soltar o aviso de fim de torneio
$formato = $dados_torneio['formato'] ?? 'rotativas';
$total_rodadas = ($formato === 'fixas') ? 3 : 7;

$torneio_encerrado = false;
if (isset($dados_torneio['rodadas']) && count($dados_torneio['rodadas']) == $total_rodadas) {
    $todas_concluidas = true;
    foreach ($dados_torneio['rodadas'] as $r) {
        if (!$r['concluida']) {
            $todas_concluidas = false;
            break;
        }
    }
    $torneio_encerrado = $todas_concluidas;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação Geral - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 10px; flex-wrap: wrap;">
            <h1>📊 Tabela de Classificação</h1>
            <div style="display: flex; gap: 10px;">
                <a href="../index.php" class="btn" style="background-color: var(--text-muted); color: white;">Início</a>
                <a href="../rodadas/rodadas.php" class="btn">⬅ Voltar para as Rodadas</a>
            </div>
        </header>

        <?php if ($torneio_encerrado && count($ranking) >= 3): ?>
            <div style="background-color: #f8fafc; border: 1px solid var(--border); padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 25px;">
                <h2 style="color: var(--text-dark); font-size: 1.3rem; font-weight: 700; margin-bottom: 5px;">🏆 Torneio Finalizado!</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 15px;">Resultados finais dos três primeiros colocados:</p>
                
                <div style="display: flex; justify-content: center; gap: 20px; font-weight: bold; font-size: 1.05rem; flex-wrap: wrap;">
                    <div style="color: #b45309;">🥇 1º Lugar: <?= htmlspecialchars($ranking[0]['nome']) ?></div>
                    <div style="color: #475569;">🥈 2º Lugar: <?= htmlspecialchars($ranking[1]['nome']) ?></div>
                    <div style="color: #c2410c;">🥉 3º Lugar: <?= htmlspecialchars($ranking[2]['nome']) ?></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Pos</th>
                        <th class="text-left">Jogador</th>
                        <th>PJ</th><th>V</th><th>D</th><th>GF</th><th>GC</th><th>SG</th>
                        <th style="background-color: #d4edda; color: #0f172a;">Pts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ranking)): ?>
                        <tr>
                            <td colspan="9" style="padding: 30px; color: var(--text-muted);">Nenhum dado computado até ao momento.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ranking as $index => $j): ?>
                            <tr>
                                <td class="fw-bold"><?= $index + 1 ?>º</td>
                                <td class="text-left"><?= htmlspecialchars($j['nome']) ?> <?= !empty($j['apelido']) ? "({$j['apelido']})" : "" ?></td>
                                <td><?= $j['jogos'] ?></td>
                                <td><?= $j['vitorias'] ?></td>
                                <td><?= $j['derrotas'] ?></td>
                                <td><?= $j['games_favor'] ?></td>
                                <td><?= $j['games_contra'] ?></td>
                                <td class="fw-bold" style="color: <?= $j['saldo_games'] >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                                    <?= $j['saldo_games'] > 0 ? '+'.$j['saldo_games'] : $j['saldo_games'] ?>
                                </td>
                                <td class="fw-bold" style="background-color: #e8f5e9; color: var(--success);"><?= $j['pontos'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>