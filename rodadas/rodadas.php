<?php
require_once '../utils/json_helper.php';
$dados_torneio = ler_json('../data/rodadas.json');
$participantes = ler_json('../data/participantes.json');

$formato = $dados_torneio['formato'] ?? 'rotativas';
$total_rodadas = ($formato === 'fixas') ? 3 : 7;

$lista_jogadores = [];
foreach ($participantes as $p) {
    $lista_jogadores[$p['id']] = $p['nome'] . (!empty($p['apelido']) ? " ({$p['apelido']})" : "");
}

$num_rodada = isset($_GET['r']) ? intval($_GET['r']) : 1;
if ($num_rodada < 1) $num_rodada = 1;
if ($num_rodada > $total_rodadas) $num_rodada = $total_rodadas;

$rodada_atual = null;
foreach ($dados_torneio['rodadas'] as $r) {
    if ($r['numero'] == $num_rodada) {
        $rodada_atual = $r;
        break;
    }
}

$exibir_aviso_fim = isset($_GET['finalizado']) && $_GET['finalizado'] == 1;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Quadras - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header class="main-header" style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div>
                <h1>Rodada <?= $num_rodada ?> de <?= $total_rodadas ?> (Duplas <?= ucfirst($formato) ?>)</h1>
                <h2>Lançamento de Resultados</h2>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="../index.php" class="btn" style="background-color: var(--text-muted); color: white;">🏠 Início</a>
                <a href="../classificacao/classificacao.php" class="btn" style="background-color: var(--success); color: white;">Ver Classificação 📊</a>
            </div>
        </header>

        <?php if ($exibir_aviso_fim): ?>
            <div style="background-color: #d1fae5; border: 1px solid #10b981; color: #065f46; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: bold;">
                ✓ Todas as rodadas do torneio foram finalizadas com sucesso!
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['erro_empate'])): ?>
            <div style="background-color: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: bold;">
                ⚠️ Erro: Não é permitido empate nas partidas de Beach Tennis! Defina um vencedor.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['erro_limite'])): ?>
            <div style="background-color: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: bold;">
                ⚠️ Erro: O limite máximo de pontuação por dupla é de 6 pontos!
            </div>
        <?php endif; ?>

        <div style="display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap;">
            <?php for($i=1; $i<=$total_rodadas; $i++): ?>
                <a href="?r=<?= $i ?>" class="btn" style="padding: 8px 12px; background-color: <?= $i == $num_rodada ? 'var(--primary)' : 'var(--border)' ?>; color: <?= $i == $num_rodada ? 'white' : 'var(--text-dark)' ?>;"><?= $i ?></a>
            <?php endfor; ?>
        </div>

        <form action="salvar_placar.php" method="POST">
            <input type="hidden" name="num_rodada" value="<?= $num_rodada ?>">
            
            <?php foreach ($rodada_atual['partidas'] as $p): ?>
                <div class="jogador-input" style="margin-bottom: 20px; padding: 20px;">
                    <h3 style="color: var(--primary-dark); font-weight: 700; border-bottom: 1px solid var(--border); padding-bottom: 5px; margin-bottom: 15px;">Quadra <?= $p['quadra'] ?></h3>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                        
                        <?php 
                        if ($p['quadra'] == 1) {
                            $nome_time_a = $lista_jogadores[$p['dupla_a'][0]] . " / " . $lista_jogadores[$p['dupla_a'][1]];
                            $nome_time_b = $lista_jogadores[$p['dupla_b'][0]] . " / " . $lista_jogadores[$p['dupla_b'][1]];
                            $val_a = $p['placar_a']; $val_b = $p['placar_b'];
                            $name_a = "partidas[{$p['id_partida']}][placar_a]"; $name_b = "partidas[{$p['id_partida']}][placar_b]";
                        } else {
                            $nome_time_a = $lista_jogadores[$p['dupla_c'][0]] . " / " . $lista_jogadores[$p['dupla_c'][1]];
                            $nome_time_b = $lista_jogadores[$p['dupla_d'][0]] . " / " . $lista_jogadores[$p['dupla_d'][1]];
                            $val_a = $p['placar_c'] ?? null; $val_b = $p['placar_d'] ?? null;
                            $name_a = "partidas[{$p['id_partida']}][placar_c]"; $name_b = "partidas[{$p['id_partida']}][placar_d]";
                        }
                        ?>

                        <div style="flex: 1; text-align: right; font-weight: 500; min-width: 150px;"><?= $nome_time_a ?></div>
                        <input type="number" name="<?= $name_a ?>" value="<?= $val_a ?>" min="0" max="6" style="width: 60px; text-align: center;" required>
                        <div style="font-weight: bold; color: var(--text-muted);">X</div>
                        <input type="number" name="<?= $name_b ?>" value="<?= $val_b ?>" min="0" max="6" style="width: 60px; text-align: center;" required>
                        <div style="flex: 1; text-align: left; font-weight: 500; min-width: 150px;"><?= $nome_time_b ?></div>
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" style="width: 100%; margin-top: 15px; background: linear-gradient(135deg, var(--text-dark) 0%, #1e293b 100%); text-transform: uppercase; letter-spacing: 0.05em;">Salvar Resultados da Rodada</button>
        </form>
    </div>
</body>
</html>