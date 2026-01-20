<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

if (!isset($_SESSION['registro_id'])) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");
$registro_id = $_SESSION['registro_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$pocket_id_sessao = $_SESSION['pocket_id'] ?? '0';

// CONFIGURAÇÕES DE SEGURANÇA
$hora_liberacao_saida = "17:00";
$tempo_minimo_almoco = 72; 
$senha_mestra = "adm123";

$hora_atual_txt = date('H:i');
$liberado_saida_horario = ($hora_atual_txt >= $hora_liberacao_saida);

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    $agora = date('Y-m-d H:i:s');
    $acao = $_POST['acao'];
    
    // Captura a senha de qualquer um dos campos preenchidos
    $senha_digitada = $_POST['senha_adm_almoco'] ?? $_POST['senha_adm_saida'] ?? '';

    if ($acao == 'ir_almoco') {
        $conn->query("UPDATE historico_custodia SET inicio_almoco = '$agora', status_atual = 'ALMOCO' WHERE id = '$registro_id'");
        $conn->query("INSERT INTO logs_eventos (registro_id, usuario_nome, evento, pocket_id) VALUES ('$registro_id', '$usuario_nome', 'INICIO_ALMOCO', '$pocket_id_sessao')");
        header("Location: painel.php");
        exit;
    } 
    
    elseif ($acao == 'voltar_almoco') {
        $res_temp = $conn->query("SELECT inicio_almoco FROM historico_custodia WHERE id = '$registro_id'");
        $dados_temp = $res_temp->fetch_assoc();
        $tempo_passado = floor((time() - strtotime($dados_temp['inicio_almoco'])) / 60);
        
        // CORREÇÃO: Verifica se o tempo passou OU se a senha está correta
        if ($tempo_passado < $tempo_minimo_almoco && $senha_digitada !== $senha_mestra) {
            $erro_almoco = "Senha incorreta!";
        } else {
            $conn->query("UPDATE historico_custodia SET fim_almoco = '$agora', status_atual = 'EM_USO' WHERE id = '$registro_id'");
            $conn->query("INSERT INTO logs_eventos (registro_id, usuario_nome, evento, pocket_id) VALUES ('$registro_id', '$usuario_nome', 'FIM_ALMOCO', '$pocket_id_sessao')");
            header("Location: painel.php");
            exit;
        }
    } 

    elseif ($acao == 'finalizar') {
        if (!$liberado_saida_horario && $senha_digitada !== $senha_mestra) {
            $erro_finalizar = "Senha incorreta!";
        } else {
            $conn->query("UPDATE historico_custodia SET data_saida = '$agora', status_atual = 'DISPONIVEL' WHERE id = '$registro_id'");
            $conn->query("INSERT INTO logs_eventos (registro_id, usuario_nome, evento, pocket_id) VALUES ('$registro_id', '$usuario_nome', 'FINALIZAR_SAIDA', '$pocket_id_sessao')");
            $voltar_para = "index.php?pocket=" . $pocket_id_sessao . "&msg=finalizado";
            session_destroy();
            header("Location: " . $voltar_para);
            exit;
        }
    }
}

$dados = $conn->query("SELECT * FROM historico_custodia WHERE id = '$registro_id'")->fetch_assoc();

// Lógica Visual
$liberado_almoco = true;
$minutos_restantes = 0;
if ($dados['status_atual'] == 'ALMOCO') {
    $minutos_passados = floor((time() - strtotime($dados['inicio_almoco'])) / 60);
    if ($minutos_passados < $tempo_minimo_almoco) {
        $liberado_almoco = false;
        $minutos_restantes = $tempo_minimo_almoco - $minutos_passados;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Pocket</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 20px; border-radius: 15px; width: 320px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .info { background: #f1f2f6; padding: 10px; border-radius: 10px; margin-bottom: 20px; text-align: left; font-size: 0.9em; border-left: 5px solid #27ae60; }
        .btn { width: 100%; padding: 15px; margin: 10px 0; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; color: white; }
        .btn-lunch { background: #f39c12; }
        .btn-return { background: #3498db; }
        .btn-exit { background: #e74c3c; margin-top: 10px; }
        .area-bloqueada { background: #fdf2f2; padding: 12px; border-radius: 8px; border: 1px solid #f8d7da; margin-top: 15px; }
        .input-senha { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; text-align: center; font-size: 16px; }
        .msg-erro { color: #e74c3c; font-size: 0.8em; margin-top: 5px; font-weight: bold; display: block; }
    </style>
</head>
<body>
<div class="card">
    <div class="info">
        <strong>USUÁRIO:</strong> <?php echo htmlspecialchars($usuario_nome); ?><br>
        <strong>POCKET:</strong> <?php echo htmlspecialchars($dados['pocket_id']); ?><br>
        <strong>STATUS:</strong> <?php echo $dados['status_atual']; ?>
    </div>

    <form method="POST">
        <?php if ($dados['status_atual'] == 'EM_USO' && empty($dados['inicio_almoco'])): ?>
            <button type="submit" name="acao" value="ir_almoco" class="btn btn-lunch">INICIAR ALMOÇO</button>
        
        <?php elseif ($dados['status_atual'] == 'ALMOCO'): ?>
            <div class="area-bloqueada" style="background: #fff4e5; border-color: #ffeeba;">
                <?php if (!$liberado_almoco): ?>
                    <span style="font-size: 0.8em; color: #856404;">⏳ Falta <strong><?php echo $minutos_restantes; ?> min</strong>.<br>Senha ADM para voltar antes:</span>
                    <input type="password" name="senha_adm_almoco" class="input-senha" placeholder="Senha">
                    <?php if(isset($erro_almoco)) echo "<span class='msg-erro'>$erro_almoco</span>"; ?>
                <?php endif; ?>
                <button type="submit" name="acao" value="voltar_almoco" class="btn btn-return">VOLTAR DO ALMOÇO</button>
            </div>
        <?php endif; ?>

        <div class="area-bloqueada">
            <?php if (!$liberado_saida_horario): ?>
                <span style="font-size: 0.8em; color: #721c24;">🔒 Saída liberada às <?php echo $hora_liberacao_saida; ?>.<br>Senha ADM para sair antes:</span>
                <input type="password" name="senha_adm_saida" class="input-senha" placeholder="Senha">
                <?php if(isset($erro_finalizar)) echo "<span class='msg-erro'>$erro_finalizar</span>"; ?>
            <?php endif; ?>
            <button type="submit" name="acao" value="finalizar" class="btn btn-exit" onclick="return confirm('Confirmar devolução?')">FINALIZAR E DEVOLVER</button>
        </div>
    </form>
</div>
</body>
</html>