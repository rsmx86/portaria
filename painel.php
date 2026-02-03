<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

// --- DIFERENÇA CRUCIAL 1: Capturar o ID do Pocket antes que ele suma ---
$pocket_referencia = $_SESSION['pocket_id'] ?? ($_GET['pocket'] ?? '0');

function buscarUsoPocket($conn, $p_id) {
    $hoje = date('Y-m-d');
    $sql = "SELECT usuario_nome, status_atual FROM historico_custodia 
            WHERE (pocket_id = '$p_id' OR pocket_final = '$p_id') 
            AND DATE(data_hora) = '$hoje' 
            ORDER BY id DESC LIMIT 1";
    $res = $conn->query($sql);
    return ($res) ? $res->fetch_assoc() : null;
}

$erro_fatal = null;
// --- DIFERENÇA CRUCIAL 2: Ajuste na trava para permitir ver o erro sem deslogar o pocket da URL ---
if (!isset($_SESSION['registro_id'])) {
    $erro_fatal = "Sessão expirada ou Pocket inválido.";
} else {
    $registro_id = $_SESSION['registro_id'];
    $pocket_id = $_SESSION['pocket_id'];
    $dados = $conn->query("SELECT * FROM historico_custodia WHERE id = '$registro_id'")->fetch_assoc();
    
    if (!$dados) {
        $erro_fatal = "Registro não encontrado no sistema.";
    }
}

// Configurações
$hora_liberacao_saida = "16:55";
$hora_atual = date('H:i');
$senha_mestra = "adm123";

// Lógica de tempo do almoço
$segundos_restantes = 0;
$liberado_voltar_tempo = true;

if (!$erro_fatal) {
    $tempo_minimo_minutos = 1; 

    if (!empty($dados['inicio_almoco']) && empty($dados['fim_almoco'])) {
        $segundos_passados = time() - strtotime($dados['inicio_almoco']);
        $segundos_totais_espera = $tempo_minimo_minutos * 60;
        
        if ($segundos_passados < $segundos_totais_espera) {
            $liberado_voltar_tempo = false;
            $segundos_restantes = $segundos_totais_espera - $segundos_passados;
        }
    }
}

// ... (Mantenha seu bloco de Processamento POST igual) ...
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$erro_fatal) {
    $agora = date('Y-m-d H:i:s');
    $acao = $_POST['acao'] ?? '';
    $senha_digitada = $_POST['senha_adm'] ?? '';

    if ($acao == 'ir_almoco') {
        $conn->query("UPDATE historico_custodia SET inicio_almoco = '$agora', status_atual = 'ALMOCO', pocket_saida_almoco = '$pocket_id' WHERE id = '$registro_id'");
        session_destroy();
        header("Location: index.php?pocket=$pocket_id&msg=bom_almoco");
        exit;
    } 
    elseif ($acao == 'voltar_almoco') {
        if ($liberado_voltar_tempo || $senha_digitada === $senha_mestra) {
            $conn->query("UPDATE historico_custodia SET fim_almoco = '$agora', status_atual = 'EM_USO', pocket_volta_almoco = '$pocket_id' WHERE id = '$registro_id'");
            header("Location: painel.php");
            exit;
        } else { $erro = "Senha ADM incorreta!"; }
    } 
    elseif ($acao == 'finalizar') {
        if ($hora_atual >= $hora_liberacao_saida || $senha_digitada === $senha_mestra) {
            $conn->query("UPDATE historico_custodia SET data_saida = '$agora', status_atual = 'FINALIZADO', pocket_final = '$pocket_id' WHERE id = '$registro_id'");
            session_destroy();
            header("Location: index.php?pocket=$pocket_id&msg=encerrado");
            exit;
        } else { $erro = "Senha ADM incorreta!"; }
    }
}

if (isset($_GET['acao']) && $_GET['acao'] == 'limpar_tela') {
    $p_id = $_SESSION['pocket_id'] ?? '0';
    session_destroy();
    header("Location: index.php?pocket=$p_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Painel de Controle</title>
    <style>
        /* Mantenha seu CSS igual */
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 10px; }
        .card { background: white; padding: 25px 15px; border-radius: 15px; width: 100%; max-width: 320px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); box-sizing: border-box; }
        .status-box { background: #f1f2f6; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: left; font-size: 0.85em; border-left: 4px solid #27ae60; }
        .btn { width: 100%; padding: 15px; margin: 5px 0; border: none; border-radius: 8px; font-weight: bold; color: white; cursor: pointer; font-size: 14px; text-decoration: none; display: block; box-sizing: border-box; }
        .btn-lunch { background: #f39c12; }
        .btn-return { background: #3498db; }
        .btn-exit { background: #e74c3c; }
        .btn-pocket { background: #34495e; padding: 15px 5px; font-size: 11px; border-radius: 10px; color: white; text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 55px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .input-senha { width: 80%; padding: 10px; margin: 10px auto; border: 1px solid #ddd; border-radius: 6px; text-align: center; font-size: 18px; display: block; }
        .erro-msg { color: #e74c3c; font-size: 13px; font-weight: bold; margin-bottom: 10px; background: #fdeaea; padding: 5px; border-radius: 4px; }
        .alerta-tempo { color: #856404; background: #fff3cd; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; border: 1px solid #ffeeba; }
        .grid-pockets { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 20px auto; width: 100%; max-width: 280px; justify-items: center; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
        label { font-size: 11px; color: #666; font-weight: bold; text-transform: uppercase; }
        .num-grande { font-size: 48px; font-weight: 900; color: #dc3545; margin: 0; }
    </style>
</head>
<body>

<div class="card">
    <?php if ($erro_fatal): ?>
        <h2 style="color: #e74c3c; margin: 0;">⚠️ Sessão Expirada</h2>
        <p style="font-size: 12px; margin-top: 5px;">Acesse novamente o pocket:</p>
        <div class="grid-pockets">
            <?php for ($i = 1; $i <= 16; $i++): 
                $uso = buscarUsoPocket($conn, $i);
                $estilo = $uso ? "background: #95a5a6; opacity: 0.8;" : "background: #3498db;";
            ?>
                <a href="painel.php?pocket=<?= $i ?>&check_pocket=<?= $i ?>" class="btn-pocket" style="<?= $estilo ?>">
                    <strong>PK-<?= $i ?></strong>
                    <?= $uso ? "<span style='font-size:7px'>OCUPADO</span>" : "" ?>
                </a>
            <?php endfor; ?>
        </div>
        
        <a href="index.php?pocket=<?= $pocket_referencia ?>" style="display:block; font-size:13px; font-weight:bold; color:#3498db; text-decoration:none; margin-top:15px; padding:10px; border:1px solid #3498db; border-radius:8px;">
            ← VOLTAR PARA LOGIN (PK-<?= $pocket_referencia ?>)
        </a>

    <?php else: ?>
        <div class="status-box">
            <b>USUÁRIO:</b> <?= htmlspecialchars($dados['usuario_nome']) ?><br>
            <b>POCKET:</b> PK-<?= $pocket_id ?><br>
            <b>STATUS:</b> <?= str_replace('_', ' ', $dados['status_atual']) ?>
        </div>

        <?php if(isset($erro)) echo "<div class='erro-msg'>$erro</div>"; ?>

        <form method="POST" id="formAcao">
            <input type="hidden" name="acao" id="inputAcao">
            <input type="hidden" name="senha_adm" id="senha_final">

            <?php if (empty($dados['inicio_almoco'])): ?>
                <button type="submit" onclick="document.getElementById('inputAcao').value='ir_almoco'" class="btn btn-lunch">INICIAR ALMOÇO</button>
            <?php elseif (empty($dados['fim_almoco'])): ?>
                <div class="alerta-tempo" id="box-timer" style="<?= $liberado_voltar_tempo ? 'background:#d4edda; color:#155724; border-color:#c3e6cb;' : '' ?>">
                    <?php if (!$liberado_voltar_tempo): ?>
                        TEMPO DE ALMOÇO:<br><b style="font-size: 20px;" id="timer-display">00:00</b>
                    <?php else: ?>
                        <b>✅ TEMPO LIBERADO!</b>
                    <?php endif; ?>
                </div>
                <div id="wrapper-senha" style="<?= $liberado_voltar_tempo ? 'display:none;' : '' ?>">
                    <label>Senha ADM p/ Antecipar:</label>
                    <input type="password" id="pass_almoco" class="input-senha" placeholder="****">
                </div>
                <button type="button" id="btn-voltar" onclick="validarVoltaAlmoco()" class="btn btn-return">
                    <?= $liberado_voltar_tempo ? 'REGISTRAR VOLTA' : 'ANTECIPAR VOLTA' ?>
                </button>
            <?php else: ?>
                <p style="color: #27ae60; font-weight: bold; font-size: 13px;">✓ Almoço Finalizado</p>
            <?php endif; ?>
            <hr>
            <?php if ($hora_atual < $hora_liberacao_saida): ?>
                <label style="color: #c0392b;">Saída Antecipada (Senha):</label>
                <input type="password" id="pass_saida" class="input-senha" placeholder="****">
            <?php else: ?>
                <p style="color: #27ae60; font-size: 11px; font-weight: bold;">✓ Horário Liberado</p>
            <?php endif; ?>
            <button type="button" onclick="confirmarSaida()" class="btn btn-exit">FINALIZAR JORNADA</button>
        </form>
        <a href="painel.php?acao=limpar_tela" style="text-decoration: none; color: #3498db; font-size: 11px; font-weight: bold; display: block; margin-top: 20px;">🔄 TROCAR POCKET / SAIR</a>
    <?php endif; ?>
</div>

<script>
// Mantenha seus scripts de cronômetro e validação exatamente como estão.
let tempoRestante = <?= (int)$segundos_restantes ?>;
let tempoAcabou = <?= $liberado_voltar_tempo ? 'true' : 'false' ?>;

if (tempoRestante > 0) {
    const display = document.getElementById('timer-display');
    const timer = setInterval(function () {
        let minutos = Math.floor(tempoRestante / 60);
        let segundos = tempoRestante % 60;
        display.innerHTML = (minutos < 10 ? "0" + minutos : minutos) + ":" + (segundos < 10 ? "0" + segundos : segundos);
        if (--tempoRestante < 0) {
            clearInterval(timer);
            tempoAcabou = true;
            document.getElementById('box-timer').style.background = "#d4edda";
            document.getElementById('box-timer').style.color = "#155724";
            document.getElementById('box-timer').style.borderColor = "#c3e6cb";
            document.getElementById('box-timer').innerHTML = "<b>✅ TEMPO LIBERADO!</b>";
            document.getElementById('wrapper-senha').style.display = "none";
            document.getElementById('btn-voltar').innerText = "REGISTRAR VOLTA";
        }
    }, 1000);
}

function validarVoltaAlmoco() {
    const passInput = document.getElementById('pass_almoco');
    document.getElementById('inputAcao').value = 'voltar_almoco';
    if (tempoAcabou) { document.getElementById('formAcao').submit(); } 
    else {
        if (passInput.value.trim() === "") { alert("Aguarde o tempo ou insira a senha ADM."); } 
        else {
            document.getElementById('senha_final').value = passInput.value;
            document.getElementById('formAcao').submit();
        }
    }
}

function confirmarSaida() {
    const senhaDigitada = document.getElementById('pass_saida') ? document.getElementById('pass_saida').value : "";
    const horaAtual = "<?= $hora_atual ?>";
    const horaLibera = "<?= $hora_liberacao_saida ?>";
    const senhaMestra = "<?= $senha_mestra ?>";
    const inicioAlmoco = "<?= $dados['inicio_almoco'] ?? '' ?>";
    const fimAlmoco = "<?= $dados['fim_almoco'] ?? '' ?>";

    if (inicioAlmoco !== "" && fimAlmoco === "") {
        if (senhaDigitada !== senhaMestra) {
            alert("⚠️ BLOQUEADO: Finalize o retorno do almoço primeiro.");
            return;
        }
    }
    if (horaAtual < horaLibera && senhaDigitada !== senhaMestra) {
        alert("⚠️ Saída antecipada requer senha ADM.");
        return;
    }
    if (confirm("Deseja encerrar a jornada e devolver o Pocket?")) {
        document.getElementById('inputAcao').value = 'finalizar';
        document.getElementById('senha_final').value = senhaDigitada;
        document.getElementById('formAcao').submit();
    }
}
</script>
</body>
</html>