<?php
function calcular_classificacao($dados_torneio, $participantes) {
    $inicial = [
        'nome' => '', 'apelido' => '', 'jogos' => 0, 'vitorias' => 0,
        'derrotas' => 0, 'games_favor' => 0, 'games_contra' => 0, 
        'saldo_games' => 0, 'pontos' => 0
    ];
    
    $ranking = [];
    foreach ($participantes as $p) {
        $ranking[$p['id']] = $inicial;
        $ranking[$p['id']]['nome'] = $p['nome'];
        $ranking[$p['id']]['apelido'] = $p['apelido'];
    }

    $rodadas = $dados_torneio['rodadas'] ?? [];

    foreach ($rodadas as $r) {
        foreach ($r['partidas'] as $p) {
            if ($p['quadra'] == 1) {
                $gl_A = isset($p['placar_a']) ? $p['placar_a'] : null;
                $gl_B = isset($p['placar_b']) ? $p['placar_b'] : null;
                $j_timeA = $p['dupla_a'] ?? [];
                $j_timeB = $p['dupla_b'] ?? [];
            } else {
                $gl_A = isset($p['placar_c']) ? $p['placar_c'] : null;
                $gl_B = isset($p['placar_d']) ? $p['placar_d'] : null;
                $j_timeA = $p['dupla_c'] ?? [];
                $j_timeB = $p['dupla_d'] ?? [];
            }

            if ($gl_A === null || $gl_B === null) {
                continue;
            }

            $gl_A = intval($gl_A);
            $gl_B = intval($gl_B);

            // Processa pontos do Time A/C
            foreach ($j_timeA as $id) {
                if (isset($ranking[$id])) {
                    $ranking[$id]['jogos']++;
                    $ranking[$id]['games_favor'] += $gl_A;
                    $ranking[$id]['games_contra'] += $gl_B;
                    if ($gl_A > $gl_B) { 
                        $ranking[$id]['vitorias']++; 
                        $ranking[$id]['pontos'] += 2; // 2 pontos por vitória
                    } else { 
                        $ranking[$id]['derrotas']++; 
                    }
                }
            }

            // Processa pontos do Time B/D
            foreach ($j_timeB as $id) {
                if (isset($ranking[$id])) {
                    $ranking[$id]['jogos']++;
                    $ranking[$id]['games_favor'] += $gl_B;
                    $ranking[$id]['games_contra'] += $gl_A;
                    if ($gl_B > $gl_A) { 
                        $ranking[$id]['vitorias']++; 
                        $ranking[$id]['pontos'] += 2; 
                    } else { 
                        $ranking[$id]['derrotas']++; 
                    }
                }
            }
        }
    }

    foreach ($ranking as $id => $dados) {
        $ranking[$id]['saldo_games'] = $dados['games_favor'] - $dados['games_contra'];
    }

    uasort($ranking, function($a, $b) {
        if ($a['pontos'] != $b['pontos']) return $b['pontos'] <=> $a['pontos'];
        return $b['saldo_games'] <=> $a['saldo_games'];
    });

    return array_values($ranking);
}