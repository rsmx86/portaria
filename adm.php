<?php
date_default_timezone_set('America/Sao_Paulo');
$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

$filtro_pocket = $_GET['filtro_pocket'] ?? '';
$data_inicio = $_GET['data_inicio'] ?? date('Y-m-d');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');

// Query buscando detalhes da tabela principal
$sql = "SELECT * FROM historico_custodia 
        WHERE DATE(data_hora) BETWEEN '$data_inicio' AND '$data_fim'";

if ($filtro_pocket != '') { $sql .= " AND pocket_id = '$filtro_pocket'"; }
$sql .= " ORDER BY data_hora DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>ADM - Controle de Fluxo</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 20px; color: #333; }
        .container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        
        h2 { color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        
        .filtros { display: flex; gap: 15px; margin-bottom: 25px; background: #ffffff; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; align-items: flex-end; }
        .filtros div { display: flex; flex-direction: column; gap: 5px; }
        .filtros label { font-size: 12px; font-weight: bold; color: #64748b; }
        .filtros input, .filtros select { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; }
        
        .legenda { display: flex; gap: 20px; margin-bottom: 15px; font-size: 13px; font-weight: 500; }
        .legenda-item { display: flex; align-items: center; gap: 8px; }
        .box-red { width: 15px; height: 15px; background: #ef4444; border-radius: 3px; }

        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #f8fafc; color: #475569; padding: 15px; text-align: left; border-bottom: 2px solid #e2e8f0; font-size: 13px; }
        td { padding: 14px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-normal { background: #dcfce7; color: #166534; }
        .badge-antecipada { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        
        .time-box { display: block; font-size: 13px; color: #1e293b; font-weight: 600; }
        .time-label { display: block; font-size: 10px; color: #94a3b8; font-weight: normal; }

        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.2s; text-decoration: none; }
        .btn-search { background: #3b82f6; color: white; }
        .btn-excel { background: #10b981; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Painel de Controle de Pockets</h2>

    <div class="legenda">
        <div class="legenda-item"><div class="box-red"></div> SAÍDA ANTECIPADA (LIBERADA COM SENHA ADM)</div>
    </div>

    <form method="GET" class="filtros">
        <div>
            <label>Equipamento</label>
            <select name="filtro_pocket">
                <option value="">Todos os Pockets</option>
                <?php for($i=1; $i<=20; $i++): ?>
                <option value="<?= $i ?>" <?= $filtro_pocket == $i ? 'selected' : '' ?>>Pocket <?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label>Data Início</label>
            <input type="date" name="data_inicio" value="<?= $data_inicio ?>">
        </div>
        <div>
            <label>Data Fim</label>
            <input type="date" name="data_fim" value="<?= $data_fim ?>">
        </div>
        <button type="submit" class="btn btn-search">Atualizar Relatório</button>
        <button type="button" onclick="exportarExcel()" class="btn btn-excel">Baixar Excel</button>
    </form>

    <table id="tabelaDados">
        <thead>
            <tr>
                <th>Usuário / Patrimônio</th>
                <th>Pocket</th>
                <th>Retirada (Login)</th>
                <th>Início Almoço</th>
                <th>Volta Almoço</th>
                <th>Devolução Final</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res->fetch_assoc()): 
                $hora_saida = $row['data_saida'] ? date('H:i', strtotime($row['data_saida'])) : '';
                $is_antecipada = ($row['data_saida'] && $hora_saida < '17:00');
            ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($row['usuario_nome']) ?></strong><br>
                    <small style="color: #64748b;">Pat: <?= $row['patrimonio'] ?></small>
                </td>
                <td><span class="badge" style="background:#e2e8f0; color:#475569">PK-<?= $row['pocket_id'] ?></span></td>
                
                <td>
                    <span class="time-box"><?= date('H:i', strtotime($row['data_hora'])) ?></span>
                    <span class="time-label"><?= date('d/m/y', strtotime($row['data_hora'])) ?></span>
                </td>

                <td>
                    <span class="time-box"><?= $row['inicio_almoco'] ? date('H:i', strtotime($row['inicio_almoco'])) : '--:--' ?></span>
                </td>

                <td>
                    <span class="time-box"><?= $row['fim_almoco'] ? date('H:i', strtotime($row['fim_almoco'])) : '--:--' ?></span>
                </td>

                <td>
                    <?php if($row['data_saida']): ?>
                        <span class="badge <?= $is_antecipada ? 'badge-antecipada' : 'badge-normal' ?>">
                            <?= $is_antecipada ? '⚠ SAÍDA ANTECIPADA' : 'SAÍDA OK' ?>
                        </span>
                        <span class="time-box" style="<?= $is_antecipada ? 'color: #ef4444;' : '' ?>">
                            <?= date('H:i', strtotime($row['data_saida'])) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#fef9c3; color:#854d0e;">EM USO</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function exportarExcel() {
    let tabela = document.getElementById("tabelaDados");
    let rows = tabela.querySelectorAll("tr");
    let csv = [];
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length; j++) row.push('"' + cols[j].innerText.replace(/\n/g, " ") + '"');
        csv.push(row.join(";"));
    }
    let csvFile = new Blob(["\ufeff" + csv.join("\n")], {type: "text/csv;charset=utf-8;"});
    let downloadLink = document.createElement("a");
    downloadLink.download = "relatorio_pockets.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.click();
}
</script>

</body>
</html>