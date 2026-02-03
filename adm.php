<?php
date_default_timezone_set('America/Sao_Paulo');
$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

$data_selecionada = $_GET['data_filtro'] ?? date('Y-m-d');
$filtro_usuario   = $_GET['f_usuario'] ?? '';

// NOVOS PARÂMETROS DE ORDENAÇÃO
$ordem = $_GET['ordem'] ?? 'usuario_nome'; // Padrão por nome
$dir   = $_GET['dir'] ?? 'ASC';

$sql = "SELECT * FROM historico_custodia WHERE DATE(data_hora) = '$data_selecionada'";

if (!empty($filtro_usuario)) {
    $sql .= " AND usuario_nome LIKE '%" . $conn->real_escape_string($filtro_usuario) . "%'";
}

// APLICA A ORDEM ESCOLHIDA
$sql .= " ORDER BY $ordem $dir";
$res = $conn->query($sql);

$registros_base = [];
if ($res) {
    while($row = $res->fetch_assoc()) { $registros_base[] = $row; }
}

$linhas_por_pagina = 18;
$total_vazios = $linhas_por_pagina - count($registros_base);
// Se houver mais de 18 registros, ele preenche até completar a próxima página cheia
if (count($registros_base) > 0) {
    $total_vazios = $linhas_por_pagina - (count($registros_base) % $linhas_por_pagina);
    if ($total_vazios == $linhas_por_pagina) $total_vazios = 0;
}

if ($total_vazios > 0 && $total_vazios < $linhas_por_pagina) {
    for ($i = 0; $i < $total_vazios; $i++) { $registros_base[] = ['vazio' => true]; }
}

$paginas = array_chunk($registros_base, $linhas_por_pagina);
if(empty($paginas)) $paginas = [array_fill(0, 18, ['vazio' => true])];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: A4 landscape; margin: 0.6cm; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; color: #000; font-size: 10px; }
        .container { width: 100%; max-width: 1060px; margin: auto; padding: 5px; }
        .header-print { display: flex; align-items: center; justify-content: space-between; border-bottom: 1.5px solid #000; padding-bottom: 5px; margin-bottom: 8px; }
        .header-print img { height: 35px; }
        .header-info { text-align: right; line-height: 1.2; }
        .header-info h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th { background: #f2f2f2; padding: 5px; font-size: 9px; border: 1px solid #000; text-transform: uppercase; }
        td { border: 1px solid #000; height: 26px; vertical-align: middle; }
        .cell-data { display: flex; align-items: center; justify-content: center; gap: 5px; }
        .time-txt { font-weight: bold; font-size: 11px; }
        .pk-label { font-size: 12.5px; color: #333; background: #f9f9f9; padding: 1px 3px; border: 0.5px solid #aaa; border-radius: 2px; }
        .user-name { text-align: left; padding-left: 6px; font-weight: bold; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .assinatura-espaco { border-bottom: 1px solid #000; width: 110px; margin: 0 auto; height: 14px; }
        .page-break { page-break-after: always; }
        
        /* Botões de Ordenação */
        .btn-sort { text-decoration: none; color: #000; font-size: 10px; }

        @media print {
            .no-print { display: none !important; }
            th { background: #eee !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-print">
        <img src="R.png" alt="Logo">
        <div class="header-info">
            <h2>Controle de Custódia de Pockets</h2>
            <span>Data: <strong><?= date('d/m/Y', strtotime($data_selecionada)) ?></strong></span>
        </div>
    </div>

    <div class="no-print" style="background:#eee; padding:10px; margin-bottom:10px; border-radius:4px;">
        <form method="GET" style="display: flex; gap: 10px; align-items: center;">
            <strong>Filtros:</strong>
            <input type="date" name="data_filtro" value="<?= $data_selecionada ?>">
            <input type="text" name="f_usuario" placeholder="Nome do usuário" value="<?= $filtro_usuario ?>">
            
            <input type="hidden" name="ordem" value="<?= $ordem ?>">
            <input type="hidden" name="dir" value="<?= $dir ?>">

            <button type="submit">🔍 Filtrar</button>
            
            <span style="margin-left: 10px;">Ordenar por:</span>
            <a href="?data_filtro=<?= $data_selecionada ?>&f_usuario=<?= $filtro_usuario ?>&ordem=usuario_nome&dir=ASC" style="font-size: 11px;">[ Nome A-Z ]</a>
            <a href="?data_filtro=<?= $data_selecionada ?>&f_usuario=<?= $filtro_usuario ?>&ordem=data_hora&dir=ASC" style="font-size: 11px;">[ Hora 0-9 ]</a>
            
            <a href="monitor.php" style="margin-left:auto; background:#27ae60; color:white; padding:5px 10px; text-decoration:none; border-radius:4px; font-weight:bold;">📱 MONITOR MOBILE</a>
            <button type="button" onclick="window.print()" style="background:#2c3e50; color:white; border:none; padding:5px 15px; border-radius:4px; cursor:pointer; font-weight:bold;">🖨️ IMPRIMIR</button>
			<a href="cadastro.php" style="margin-right:auto; background:#f9f9f9; color:blue; padding:5px 12px; text-decoration:none; border-radius: 6px; font-weight:bold;">CADASTRO</a>
        </form>
    </div>

    <?php foreach($paginas as $index => $linhas): ?>
      <div class="<?= ($index < count($paginas) - 1) ? 'page-break' : '' ?>">
        <table>
    <thead>
        <tr>
            <th width="200">Colaborador</th>
            <th width="110" style="background: #f9f9f9;">Entrada</th>
            <th width="110" style="background: #f0f0f0;">Almoço (S)</th>
            <th width="110" style="background: #f9f9f9;">Almoço (V)</th>
            <th width="110" style="background: #f0f0f0;">Saída Final</th>
            <th>Assinatura do Colaborador</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($linhas as $reg): $is_v = isset($reg['vazio']); ?>
        <tr>
            <td class="user-name">
                <?= !$is_v ? htmlspecialchars(substr($reg['usuario_nome'], 0, 35)) : '' ?>
            </td>
            
            <?php 
            $colunas = [
                ['h' => $reg['data_hora'] ?? '', 'p' => $reg['pocket_id'] ?? '', 'bg' => '#f9f9f9'],
                ['h' => $reg['inicio_almoco'] ?? '', 'p' => $reg['pocket_saida_almoco'] ?? '', 'bg' => '#f0f0f0'],
                ['h' => $reg['fim_almoco'] ?? '', 'p' => $reg['pocket_volta_almoco'] ?? '', 'bg' => '#f9f9f9'],
                ['h' => $reg['data_saida'] ?? '', 'p' => $reg['pocket_final'] ?? '', 'bg' => '#f0f0f0']
            ];

            foreach($colunas as $col): ?>
            <td style="background: <?= $col['bg'] ?>;">
                <?php if(!$is_v && !empty($col['h'])): ?>
                <div class="cell-data">
                    <span class="time-txt"><?= date('H:i', strtotime($col['h'])) ?></span>
                    <span class="pk-label">PKT-<?= $col['p'] ?: '??' ?></span>
                </div>
                <?php endif; ?>
            </td>
            <?php endforeach; ?>

            <td><div class="assinatura-espaco"></div></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
        <div style="text-align: right; font-size: 9px;">Página <?= $index + 1 ?> de <?= count($paginas) ?></div>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>