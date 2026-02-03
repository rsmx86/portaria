<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

$conn = new mysqli("localhost", "root", "", "controle_pockets");

$pocket_url = $_GET['pocket'] ?? '0';

$pockets_disponiveis = [
    "1" => "PAT-3339", "2" => "PAT-3262", "3" => "PAT-4021", "4" => "PAT-3381",
    "5" => "PAT-4093", "6" => "PAT-3263", "7" => "PAT-3386", "8" => "PAT-3240",
    "9" => "PAT-3239", "10" => "PAT-3269", "11" => "PAT-3264", "12" => "PAT-3257",
    "13" => "PAT-3258", "14" => "PAT-3270", "15" => "PAT-3250", "16" => "PAT-3233",
];

$trava_ativa = false;
$usuario_anterior = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_informado = mysqli_real_escape_string($conn, $_POST['usuario']);
    $senha_informada = $_POST['senha']; 
    $confirmado_duplo = isset($_POST['confirmado_duplo']) ? true : false;
    
    $result = $conn->query("SELECT * FROM usuarios WHERE login = '$login_informado' LIMIT 1");

    if ($result && $result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        
        if (password_verify($senha_informada, $user_data['senha'])) {
            $nome_completo = $user_data['nome_completo'];

            // --- INÍCIO DA TRAVA DE POCKET EM USO ---
            if (!$confirmado_duplo) {
                $sql_check_uso = "SELECT usuario_nome FROM historico_custodia 
                                  WHERE pocket_id = '$pocket_url' 
                                  AND DATE(data_hora) = CURDATE() 
                                  AND status_atual != 'FINALIZADO'
                                  ORDER BY id DESC LIMIT 1";
                $res_check = $conn->query($sql_check_uso);
                
                if ($res_check && $res_check->num_rows > 0) {
                    $dados_uso = $res_check->fetch_assoc();
                    // Se quem está usando NÃO é a própria pessoa tentando logar
                    if ($dados_uso['usuario_nome'] !== $nome_completo) {
                        $trava_ativa = true;
                        $usuario_anterior = $dados_uso['usuario_nome'];
                    }
                }
            }
            // --- FIM DA TRAVA ---

            if (!$trava_ativa) {
                // VERIFICA SE O USUÁRIO JÁ TEM UMA JORNADA ABERTA HOJE
                $sql_jornada = "SELECT id FROM historico_custodia 
                                WHERE usuario_nome = '$nome_completo' 
                                AND status_atual IN ('EM_USO', 'ALMOCO') 
                                AND DATE(data_hora) = CURDATE() 
                                ORDER BY id DESC LIMIT 1";
                $res_jornada = $conn->query($sql_jornada);
                $jornada_ativa = $res_jornada->fetch_assoc();

                if ($jornada_ativa) {
                    $_SESSION['registro_id'] = $jornada_ativa['id'];
                } else {
                    $patrimonio = $pockets_disponiveis[$pocket_url] ?? 'NÃO CADASTRADO';
                    $data_hora = date('Y-m-d H:i:s');
                    $assinatura_hash = hash('sha256', $data_hora . $nome_completo . $pocket_url);
                    
                    $stmt = $conn->prepare("INSERT INTO historico_custodia (data_hora, usuario_nome, pocket_id, patrimonio, hash_assinatura, status_atual, obs_acesso) VALUES (?, ?, ?, ?, ?, 'EM_USO', 'ENTRADA')");
                    $stmt->bind_param("sssss", $data_hora, $nome_completo, $pocket_url, $patrimonio, $assinatura_hash);
                    $stmt->execute();
                    $_SESSION['registro_id'] = $conn->insert_id;
                }

                $_SESSION['usuario_nome'] = $nome_completo;
                $_SESSION['pocket_id'] = $pocket_url;
                header("Location: painel.php");
                exit;
            }
        } else { $erro = "Senha incorreta!"; }
    } else { $erro = "Usuário não encontrado!"; }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - PK-<?php echo $pocket_url; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 15px; }
        .login-card { background: white; padding: 30px; border-radius: 15px; width: 100%; max-width: 340px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .info-pocket { background: #f8f9fa; padding: 10px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; font-weight: bold; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #27ae60; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .msg-alerta { padding: 10px; border-radius: 8px; font-size: 0.9em; margin-bottom: 15px; }
        .msg-blue { background: #d1ecf1; color: #0c5460; }
        .msg-green { background: #d4edda; color: #155724; }
        .error { color: #e74c3c; font-size: 0.9em; display: block; margin-bottom: 10px; }
        
        /* Estilos da Trava */
        #overlay-trava { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: white; z-index: 999; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; text-align: center; box-sizing: border-box; }
    </style>
</head>
<body>

<?php if ($trava_ativa): ?>
    <div id="overlay-trava">
        <h1 style="font-size: 70px; color: #e74c3c; margin: 0;">PK-<?= $pocket_url ?></h1>
        <p style="font-size: 18px; color: #2c3e50;">POCKET JÁ EM USO PELO USUÁRIO:<br>
        <b style="font-size: 22px; text-transform: uppercase;"><?= $usuario_anterior ?></b></p>
        <p style="font-weight: bold; margin-top: 20px;">DESEJA PROSSEGUIR?</p>
        
        <form method="POST" id="formTrava">
            <input type="hidden" name="usuario" value="<?= htmlspecialchars($_POST['usuario']) ?>">
            <input type="hidden" name="senha" value="<?= htmlspecialchars($_POST['senha']) ?>">
            <input type="hidden" name="confirmado_duplo" value="1">
            
            <button type="button" onclick="confirmarAssinatura()" style="background: #27ae60; margin-bottom: 10px;">SIM</button>
            <a href="index.php?pocket=<?= $pocket_url ?>" style="text-decoration: none; color: #e74c3c; font-weight: bold; display: block; margin-top: 15px;">NÃO, VOLTAR</a>
        </form>
    </div>
    <script>
    function confirmarAssinatura() {
        if (confirm("⚠️ SE PROSSEGUIR VAI REGISTRAR A SUA ASSINATURA NESTE POCKET, CIENTE DA SITUAÇÃO?")) {
            document.getElementById('formTrava').submit();
        }
    }
    </script>
<?php endif; ?>

<div class="login-card">
    <div class="info-pocket">POCKET: PK-<?php echo htmlspecialchars($pocket_url); ?></div>
    
    <?php 
    if(isset($_GET['msg']) && $_GET['msg'] == 'bom_almoco') echo "<div class='msg-alerta msg-blue'>🥪 Almoço registrado!</div>";
    if(isset($_GET['msg']) && $_GET['msg'] == 'encerrado') echo "<div class='msg-alerta msg-green'>✅ Jornada Finalizada!</div>";
    ?>

    <?php if(isset($erro)) echo "<span class='error'>$erro</span>"; ?>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Login" required autocomplete="off">
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">ENTRAR</button>
    </form>
</div>
</body>
</html>