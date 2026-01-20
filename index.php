<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

// 1. Conexão com o Banco
$conn = new mysqli("localhost", "root", "", "controle_pockets");
if ($conn->connect_error) { die("Erro de conexão: " . $conn->connect_error); }

// 2. Mapeamento de Patrimônio
$pockets_disponiveis = [
    "1" => "PAT-312312",
    "2" => "PAT-445566",
    "3" => "PAT-778899",
	"4" => "PAT-778899",
	"5" => "PAT-778899",
	"6" => "PAT-778899",
	"7" => "PAT-778899",
	"8" => "PAT-778899",
	"9" => "PAT-778899",
	"10" => "PAT-778899",
	"11" => "PAT-778899",
    "12" =>"PAT-3257",	
];

$pocket_id = $_GET['pocket'] ?? '0';
$patrimonio = $pockets_disponiveis[$pocket_id] ?? 'NÃO CADASTRADO';

// 3. Lógica de Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_informado = mysqli_real_escape_string($conn, $_POST['usuario']);
    $senha_informada = $_POST['senha']; 
    
    $sql_user = "SELECT * FROM usuarios WHERE login = '$login_informado' AND senha = '$senha_informada' LIMIT 1";
    $result = $conn->query($sql_user);

    if ($result && $result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        $nome_completo = $user_data['nome_completo'];
        $data_hora = date('Y-m-d H:i:s');
        
        $assinatura_hash = hash('sha256', $data_hora . $nome_completo . $pocket_id . $patrimonio);
        
        $stmt = $conn->prepare("INSERT INTO historico_custodia (data_hora, usuario_nome, pocket_id, patrimonio, hash_assinatura, status_atual) VALUES (?, ?, ?, ?, ?, 'EM_USO')");
        $stmt->bind_param("sssss", $data_hora, $nome_completo, $pocket_id, $patrimonio, $assinatura_hash);
        
        if ($stmt->execute()) {
            $novo_id_registro = $conn->insert_id; 

            // Registra explicitamente o STATUS de login no log de eventos
            $evento_login = "LOGIN_RETIRADA_EQUIPAMENTO";
            $sql_log = "INSERT INTO logs_eventos (registro_id, usuario_nome, evento, pocket_id) 
                        VALUES ('$novo_id_registro', '$nome_completo', '$evento_login', '$pocket_id')";
            
            $conn->query($sql_log);

            // Salva na Sessão para o painel saber quem é
            $_SESSION['registro_id'] = $novo_id_registro;
            $_SESSION['usuario_nome'] = $nome_completo;
            $_SESSION['pocket_id'] = $pocket_id;
            
            $sucesso = true;
        }
        $stmt->close();
    } else {
        $erro = "Login ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login de Custódia</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 300px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 16px; }
        .info-pocket { background: #f8f9fa; padding: 10px; border-radius: 6px; font-size: 0.9em; color: #666; margin-bottom: 20px; border: 1px solid #eee; }
        .success { color: #27ae60; font-weight: bold; }
        .error { color: #e74c3c; font-weight: bold; font-size: 0.9em; }
    </style>
</head>
<body>
<div class="login-card">
    <h2 style="color: #2c3e50; margin-top: 0;">Retirar Pocket</h2>
    <div class="info-pocket">
        Aparelho ID: <strong><?php echo $pocket_id; ?></strong><br>
        Patrimônio: <strong><?php echo $patrimonio; ?></strong>
    </div>

    <?php if (isset($sucesso)): ?>
        <div class="success">
            <p>POSSE REGISTRADA!</p>
            <p>Aguarde redirecionamento...</p>
        </div>
        <meta http-equiv="refresh" content="1;url=painel.php">
        <script>setTimeout(() => { window.location.href = 'painel.php'; }, 1000);</script>
    <?php else: ?>
        <?php if(isset($erro)) echo "<p class='error'>$erro</p>"; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Login" required autocomplete="off">
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">CONFIRMAR E ENTRAR</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>