<?php
require_once '../utils/json_helper.php';
require_once '../utils/sorteio.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jogadores_post = $_POST['jogadores'] ?? [];
    $participantes = [];
    $id_cont = 1;

    foreach ($jogadores_post as $jogador) {
        $participantes[] = [
            'id' => $id_cont++, 'nome' => $jogador['nome'], 'apelido' => $jogador['apelido']
        ];
    }

    gravar_json('../data/participantes.json', $participantes);
    $rodadas_geradas = gerar_rodadas_rotativas();
    
    $dados_torneio = [ "formato" => "rotativas", "rodadas" => $rodadas_geradas ];
    gravar_json('../data/rodadas.json', $dados_torneio);

    header('Location: ../rodadas/rodadas.php');
    exit;
}