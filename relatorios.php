<?php
date_default_timezone_set('America/Sao_Paulo');
$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

// Filtros
$f_data_inicio = $_GET['d_inicio'] ?? date('Y-m-d');
$f_data_fim    = $_GET['d_fim'] ?? date('Y-m-d');
$f_usuario     = $_GET['f_user'] ?? '';
$f_pocket      = $_GET['f_pocket'] ?? '';

// Construção da Query
$where = "WHERE DATE(data_hora) BETWEEN '$f_data_inicio' AND '$f_data_fim'";
if (!empty($f_usuario)) $where .= " AND usuario_nome LIKE '%$f_usuario%'";
if (!empty($f_pocket))  $where .= " AND (pocket_id = '$f_pocket' OR pocket_final = '$f_pocket')";

$sql = "SELECT * FROM historico_custodia $where ORDER BY data_hora DESC";
$res = $conn->query($sql);

// Função para calcular tempo total (descontando almoço)
function calcularTempoLiquido($reg) {
    if (empty($reg['data_hora']) || empty($reg['data_saida'])) return "Pendente";
    
    $inicio = strtotime($reg['data_hora']);
    $fim = strtotime($reg['data_saida']);
    $total_segundos = $fim - $inicio;

    // Se houve almoço completo, desconta o tempo de almoço
    if (!empty($reg['inicio_almoco']) && !empty($reg['fim_almoco'])) {
        $almoco_duracao = strtotime($reg['fim_almoco']) - strtotime($reg['inicio_almoco']);
        $total_segundos -= $almoco_duracao;
    }

    $horas = floor($total_segundos / 3600);
    $minutos = floor(($total_segundos % 3600) / 60);
    return sprintf("%02dh %02dm", $horas, $minutos);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios Detalhados</title>
    <style>
        body { font-family: sans-serif; background: #f0f3f5; margin: 0; padding: 10px; font-size: 14px; }
        .filtro-card { background: #fff; padding: 15px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .relatorio-card { background: #fff; padding: 12px; border-radius: 8px; margin-bottom: 12px; border-left: 5px solid #34495e; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        
        .header-rep { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 8px; }
        .user-name { font-weight: bold; color: #2c3e50; text-transform: uppercase; font-size: 13px; }
        .data-txt { font-size: 11px; color: #7f8c8d; }
        
        .grid-detalhes { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px; }
        .item-det { color: #555; }
        .item-det b { color: #333; }
        
        .tempo-total { background: #e8f4fd; padding: 5px 10px; border-radius: 5px; display: inline-block; margin-top: 8px; font-weight: bold; color: #2980b9; }
        .alerta-saida { color: #e74c3c; font-weight: bold; background: #fdf2f2; padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        
        input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-busca { background: #2c3e50; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="filtro-card">
    <h3 style="margin:0 0 10px 0">🔍 Filtros de Relatório</h3>
    <form method="GET">
        <div style="display:flex; gap:10px;">
            <div style="flex:1"><label>Início:</label><input type="date" name="d_inicio" value="<?= $f_data_inicio ?>"></div>
            <div style="flex:1"><label>Fim:</label><input type="date" name="d_fim" value="<?= $f_data_fim ?>"></div>
        </div>
        <input type="text" name="f_user" placeholder="Nome do Usuário" value="<?= $f_usuario ?>">
        <input type="number" name="f_pocket" placeholder="Nº do Pocket" value="<?= $f_pocket ?>">
        <button type="submit" class="btn-busca">GERAR RELATÓRIO</button>
    </form>
    <a href="monitor.php" style="display:block; text-align:center; margin-top:10px; color:#7f8c8d; font-size:12px;">← Voltar ao Monitor</a>
</div>

<?php if ($res && $res->num_rows > 0): ?>
    <?php while($reg = $res->fetch_assoc()): 
        $saida_ante = false;
        if (!empty($reg['data_saida'])) {
            $hora_saida = date('H:i', strtotime($reg['data_saida']));
            if ($hora_saida < '17:00') $saida_ante = true;
        }
    ?>
    <div class="relatorio-card">
        <div class="header-rep">
            <div>
                <span class="user-name"><?= htmlspecialchars($reg['usuario_nome']) ?></span><br>
                <span class="data-txt">📅 <?= date('d/m/Y', strtotime($reg['data_hora'])) ?></span>
            </div>
            <?php if($saida_ante): ?>
                <span class="alerta-saida">⚠️ SAÍDA ANTECIPADA</span>
            <?php endif; ?>
        </div>

        <div class="grid-detalhes">
            <div class="item-det">Início: <b><?= date('H:i', strtotime($reg['data_hora'])) ?> (PK-<?= $reg['pocket_id'] ?>)</b></div>
            <div class="item-det">Almoço (S): <b><?= $reg['inicio_almoco'] ? date('H:i', strtotime($reg['inicio_almoco'])) : '--:--' ?></b></div>
            <div class="item-det">Almoço (V): <b><?= $reg['fim_almoco'] ? date('H:i', strtotime($reg['fim_almoco'])) : '--:--' ?></b></div>
            <div class="item-det">Devolução: <b><?= $reg['data_saida'] ? date('H:i', strtotime($reg['data_saida'])) : 'Aberto' ?> (PK-<?= $reg['pocket_final'] ?: $reg['pocket_id'] ?>)</b></div>
        </div>

        <div class="tempo-total">
            🕒 Tempo Total de Uso: <?= calcularTempoLiquido($reg) ?>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; color:#999;">Nenhum registro para este filtro.</p>
<?php endif; ?>

</body>
</html>