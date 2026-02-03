<?php
date_default_timezone_set('America/Sao_Paulo');
$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

// SEU ARRAY OFICIAL (Centralizado aqui)
$pockets_patrimonio = [
    "1" => "PAT-3339", "2" => "PAT-3262", "3" => "PAT-4021", "4" => "PAT-3381",
    "5" => "PAT-4093", "6" => "PAT-3263", "7" => "PAT-3386", "8" => "PAT-3240",
    "9" => "PAT-3239", "10" => "PAT-3269", "11" => "PAT-3264", "12" => "PAT-3257",
    "13" => "PAT-3258", "14" => "PAT-3270", "15" => "PAT-3250", "16" => "PAT-3233",
];

// Lógica de Status em tempo real
$pockets_status = [];
foreach ($pockets_patrimonio as $num => $pat) {
    $pockets_status[$num] = ['pat' => $pat, 'status' => 'DISPONÍVEL', 'user' => ''];
}

$hoje = date('Y-m-d');
$busca_ativos = $conn->query("SELECT pocket_id, usuario_nome, status_atual FROM historico_custodia WHERE DATE(data_hora) = '$hoje' AND status_atual IN ('EM_USO', 'ALMOCO')");
while($at = $busca_ativos->fetch_assoc()){
    if(isset($pockets_status[$at['pocket_id']])){
        $pockets_status[$at['pocket_id']]['status'] = $at['status_atual'];
        $pockets_status[$at['pocket_id']]['user'] = $at['usuario_nome'];
    }
}

$data_filtro = $_GET['data'] ?? date('Y-m-d');
$res = $conn->query("SELECT * FROM historico_custodia WHERE DATE(data_hora) = '$data_filtro' ORDER BY data_hora DESC");

function formatarV2($hora, $pk, $lista) {
    if (empty($hora)) return "<span style='color:#ccc'>--</span>";
    $pat = $lista[$pk] ?? "S/P";
    $h = date('H:i', strtotime($hora));
    return "<div class='mini-stack'><b class='pk'>PK-$pk</b><span class='pat'>$pat</span><span class='time'>$h</span></div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Mobile</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 10px; }
        .header { background: #2c3e50; color: white; padding: 12px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        
        /* GAVETAS */
        .sidebar { position: fixed; top: 0; width: 280px; height: 100%; background: #fff; box-shadow: 0 0 15px rgba(0,0,0,0.2); transition: 0.3s; z-index: 1000; padding: 15px; overflow-y: auto; }
        #sidebar-status { right: -310px; }
        #sidebar-status.active { right: 0; }
        #sidebar-ativos { left: -310px; }
        #sidebar-ativos.active { left: 0; }

        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); display: none; z-index: 999; }
        .overlay.active { display: block; }

        /* Estilos Internos */
        .pocket-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; font-size: 13px; }
        .card-main { background: white; border-radius: 10px; padding: 10px; margin-bottom: 8px; border-left: 4px solid #2c3e50; }
        .grid-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; text-align: center; }
        .mini-stack { display: flex; flex-direction: column; line-height: 1.1; }
        .mini-stack .pk { font-size: 11px; color: #2980b9; }
        .mini-stack .pat { font-size: 9px; color: #27ae60; font-family: monospace; }
        .mini-stack .time { font-size: 12px; font-weight: bold; }
        
        .status-badge { font-size: 9px; padding: 2px 6px; border-radius: 4px; color: white; font-weight: bold; }
    </style>
</head>
<body>

<div class="overlay" id="overlay" onclick="closeAll()"></div>
 <a href="adm.php" style="display:block; text-align:center; margin-top:10px; color:#7f8c8d; font-size:12px;">← Voltar ao Painel ADM</a>

<div class="sidebar" id="sidebar-ativos">
    <h3 style="margin-top:0; color:#2c3e50;">⚙️ Ativos Cadastrados</h3>
    <p style="font-size:11px; color:#666;">Lista de patrimônios vinculados aos números dos pockets.</p>
    <hr>
    <?php foreach($pockets_patrimonio as $n => $p): ?>
        <div class="pocket-row">
            <span><b>PK-<?= $n ?></b></span>
            <span style="font-family:monospace; color:#27ae60;"><?= $p ?></span>
        </div>
    <?php endforeach; ?>
</div>

<div class="sidebar" id="sidebar-status">
    <h3 style="margin-top:0; color:#2c3e50;">📊 Status Atual</h3>
    <hr>
    <?php foreach($pockets_status as $n => $p): ?>
        <div style="background:#f9f9f9; padding:10px; border-radius:6px; margin-bottom:6px; border:1px solid #ddd;">
            <span class="status-badge" style="float:right; background:<?= $p['status']=='DISPONÍVEL'?'#27ae60':($p['status']=='ALMOCO'?'#f39c12':'#2980b9') ?>;">
                <?= str_replace('_', ' ', $p['status']) ?>
            </span>
            <b style="font-size:14px;">PK-<?= $n ?></b><br>
            <small style="color:#7f8c8d;"><?= $p['pat'] ?></small>
            <?php if($p['user']): ?>
                <div style="font-size:11px; margin-top:5px; border-top:1px solid #eee; padding-top:3px;">👤 <?= htmlspecialchars($row['usuario_nome'] ?? $p['user']) ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<a href="relatorios.php" style="display:inline-block; background:#8e44ad; color:white; padding:10px; border-radius:5px; text-decoration:none; font-weight:bold; font-size:12px; margin-bottom:10px;">📋 RELATÓRIOS COMPLETOS</a>
<div class="header">

    <button onclick="toggleSide('sidebar-ativos')" style="background:none; border:none; font-size:22px; cursor:pointer;">⚙️</button>
    <h3 style="margin:0; font-size:16px;">Monitor Mobile</h3>
    <button onclick="toggleSide('sidebar-status')" style="background:none; border:none; font-size:22px; cursor:pointer;">📊</button>
</div>

<form method="GET" style="display: flex; gap: 5px; margin-bottom: 12px;">
    <input type="date" name="data" value="<?= $data_filtro ?>" style="flex:1; padding:10px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" style="padding:10px 18px; background:#2980b9; color:#fff; border:none; border-radius:6px; font-weight:bold;">OK</button>
</form>

<?php if ($res && $res->num_rows > 0): ?>
    <?php while($row = $res->fetch_assoc()): ?>
        <div class="card-main">
            <span style="font-size:12px; font-weight:bold; color:#34495e; display:block; margin-bottom:6px; text-transform:uppercase;"><?= htmlspecialchars($row['usuario_nome']) ?></span>
            <div class="grid-row">
                <div class="col-step"><?= formatarV2($row['data_hora'], $row['pocket_id'], $pockets_patrimonio) ?></div>
                <div class="col-step"><?= formatarV2($row['inicio_almoco'], $row['pocket_saida_almoco'] ?: $row['pocket_id'], $pockets_patrimonio) ?></div>
                <div class="col-step"><?= formatarV2($row['fim_almoco'], $row['pocket_volta_almoco'], $pockets_patrimonio) ?></div>
                <div class="col-step"><?= formatarV2($row['data_saida'], $row['pocket_final'], $pockets_patrimonio) ?></div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div style="text-align:center; padding:40px; color:#95a5a6;">Nenhum registro encontrado.</div>
<?php endif; ?>

<script>
function toggleSide(id) {
    document.getElementById(id).classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}
function closeAll() {
    document.getElementById('sidebar-ativos').classList.remove('active');
    document.getElementById('sidebar-status').classList.remove('active');
    document.getElementById('overlay').classList.remove('active');
}
</script>
</body>
</html>