<?php
require_once '../utils/json_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num_rodada = intval($_POST['num_rodada']);
    $partidas_post = $_POST['partidas'] ?? [];

    $dados_torneio = ler_json('../data/rodadas.json');
    $formato = $dados_torneio['formato'] ?? 'rotativas';
    $total_rodadas = ($formato === 'fixas') ? 3 : 7;

    // VALIDAR TODOS OS PLACARES ANTES DE SALVAR
    foreach ($partidas_post as $id => $valores) {
        if (isset($valores['placar_a']) && isset($valores['placar_b'])) {
            $pa = intval($valores['placar_a']);
            $pb = intval($valores['placar_b']);
            if ($pa == $pb) {
                header("Location: rodadas.php?r=" . $num_rodada . "&erro_empate=1");
                exit;
            }
            if ($pa > 6 || $pb > 6) {
                header("Location: rodadas.php?r=" . $num_rodada . "&erro_limite=1");
                exit;
            }
        }
        if (isset($valores['placar_c']) && isset($valores['placar_d'])) {
            $pc = intval($valores['placar_c']);
            $pd = intval($valores['placar_d']);
            if ($pc == $pd) {
                header("Location: rodadas.php?r=" . $num_rodada . "&erro_empate=1");
                exit;
            }
            if ($pc > 6 || $pd > 6) {
                header("Location: rodadas.php?r=" . $num_rodada . "&erro_limite=1");
                exit;
            }
        }
    }

    // SE PASSOU NA VALIDAÇÃO, SALVA OS DADOS
    foreach ($dados_torneio['rodadas'] as &$r) {
        if ($r['numero'] == $num_rodada) {
            $r['concluida'] = true;
            foreach ($r['partidas'] as &$p) {
                $id = $p['id_partida'];
                if (isset($partidas_post[$id])) {
                    if ($p['quadra'] == 1) {
                        $p['placar_a'] = intval($partidas_post[$id]['placar_a']);
                        $p['placar_b'] = intval($partidas_post[$id]['placar_b']);
                    } else {
                        $p['placar_c'] = intval($partidas_post[$id]['placar_c']);
                        $p['placar_d'] = intval($partidas_post[$id]['placar_d']);
                    }
                }
            }
        }
    }

    gravar_json('../data/rodadas.json', $dados_torneio);

    if ($num_rodada == $total_rodadas) {
        header("Location: rodadas.php?r=" . $total_rodadas . "&finalizado=1");
    } else {
        $proxima_rodada = $num_rodada + 1;
        header("Location: rodadas.php?r=" . $proxima_rodada);
    }
    exit;
}