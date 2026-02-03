<?php
$conn = new mysqli("127.0.0.1", "root", "", "controle_pockets");

// --- 1. LÓGICA PARA CARREGAR DADOS NA EDIÇÃO ---
$edit_user = null;
if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $edit_user = $conn->query("SELECT * FROM usuarios WHERE id = '$id_edit'")->fetch_assoc();
}

// --- 2. LÓGICA PARA SALVAR (CADASTRO OU ATUALIZAÇÃO) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar'])) {
    $id = $_POST['usuario_id']; // Se vier preenchido, é edição
    $nome = $_POST['nome_completo'];
    $login = $_POST['login'];
    $senha_plana = $_POST['senha'];

    if (!empty($id)) {
        // ATUALIZAÇÃO
        if (!empty($senha_plana)) {
            // Se digitou senha nova, faz o hash e atualiza tudo
            $senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome_completo='$nome', login='$login', senha='$senha_hash' WHERE id='$id'";
        } else {
            // Se deixou a senha em branco, mantém a atual
            $sql = "UPDATE usuarios SET nome_completo='$nome', login='$login' WHERE id='$id'";
        }
        $texto_sucesso = "Usuário atualizado com sucesso!";
    } else {
        // NOVO CADASTRO
        $senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome_completo, login, senha) VALUES ('$nome', '$login', '$senha_hash')";
        $texto_sucesso = "Usuário cadastrado com segurança!";
    }

    if ($conn->query($sql)) {
        header("Location: cadastro.php?sucesso=" . urlencode($texto_sucesso));
        exit;
    } else {
        $msg_erro = "Erro: " . $conn->error;
    }
}

// Lógica para Excluir
if (isset($_GET['excluir']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM usuarios WHERE id = '$id'");
    header("Location: cadastro.php");
    exit;
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY nome_completo ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #f4f7f6; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 650px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        label { font-size: 11px; font-weight: bold; color: #555; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { background: #27ae60; color: white; border: none; padding: 12px; cursor: pointer; width: 100%; border-radius: 4px; font-weight: bold; }
        .btn-update { background: #2980b9; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        td, th { padding: 10px; border-bottom: 1px solid #eee; text-align: left; font-size: 13px; }
        .actions a { text-decoration: none; font-weight: bold; font-size: 11px; margin-right: 10px; }
        .btn-del { color: #e74c3c; }
        .btn-edit { color: #2980b9; }
        .sucesso { color: #27ae60; font-weight: bold; }
        .cancel-edit { float: right; color: #e74c3c; font-size: 11px; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h3>
        <?= $edit_user ? "✏️ Editar Usuário" : "🔐 Novo Usuário" ?>
        <?php if($edit_user): ?><a href="cadastro.php" class="cancel-edit">CANCELAR EDIÇÃO X</a><?php endif; ?>
    </h3>
    
    <?php if(isset($_GET['sucesso'])) echo "<p class='sucesso'>{$_GET['sucesso']}</p>"; ?>

    <form method="POST">
        <input type="hidden" name="usuario_id" value="<?= $edit_user['id'] ?? '' ?>">

        <label>NOME COMPLETO:</label>
        <input type="text" name="nome_completo" value="<?= $edit_user['nome_completo'] ?? '' ?>" required>
        
        <label>LOGIN (Usuário):</label>
        <input type="text" name="login" value="<?= $edit_user['login'] ?? '' ?>" required>
        
        <label>SENHA <?= $edit_user ? '(Deixe em branco para não alterar)' : '' ?>:</label>
        <input type="password" name="senha" <?= $edit_user ? '' : 'required' ?>>
        
        <button type="submit" name="salvar" class="btn <?= $edit_user ? 'btn-update' : '' ?>">
            <?= $edit_user ? "SALVAR ALTERAÇÕES" : "CADASTRAR COLABORADOR" ?>
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Login</th>
                <th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($u = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($u['nome_completo']) ?></td>
                <td><?= htmlspecialchars($u['login']) ?></td>
                <td class="actions" style="text-align:right">
                    <a href="?editar=<?= $u['id'] ?>" class="btn-edit">Editar</a>
                    <a href="?excluir=true&id=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('Remover acesso?')">Excluir</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <br>
    <a href="adm.php" style="font-size: 12px; color: #666; text-decoration:none;">← Voltar ao Painel ADM</a>
</div>

</body>
</html>