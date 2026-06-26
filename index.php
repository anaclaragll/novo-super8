<?php
// Usando __DIR__ para o PHP encontrar a pasta utils independentemente do nome da pasta do projeto
require_once __DIR__ . '/utils/json_helper.php';

$tem_jogadores = file_exists(__DIR__ . '/data/participantes.json');
$tem_rodadas = file_exists(__DIR__ . '/data/rodadas.json');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Super 8 - Beach Tennis</title>
    <link rel="stylesheet" href="css/style.css?v=1.0">
</head>
<body>
    <div class="container" style="text-align: center; padding: 40px 20px;">
        <header class="main-header">
            <div class="brand-info">
                <span class="badge-live">Torneio</span>
                <h1>Torneio Super 8</h1>
                <h2>Plataforma de Gestão de Confrontos</h2>
            </div>
        </header>
        
        <div class="dashboard-grid" style="display: flex; flex-direction: column; gap: 15px; max-width: 400px; margin: 30px auto 0;">
            <a href="configuracao/formato.php" class="btn" style="background: linear-gradient(135deg, var(--accent) 0%, #ea580c 100%); color: white;">Novo Torneio (Zerar Dados)</a>
            
            <?php if ($tem_rodadas): ?>
                <a href="rodadas/rodadas.php" class="btn">Ir para as Rodadas</a>
                <a href="classificacao/classificacao.php" class="btn" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%); color: white;">Ver Classificação</a>
            <?php elseif ($tem_jogadores): ?>
                <a href="configuracao/formato.php" class="btn">Configurar Formato de Duplas</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>