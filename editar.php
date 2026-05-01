<?php
require 'conexao.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    header("Location: index.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);

    if (empty($nome) || empty($email) || $idade <= 0) {
        $erro = 'Preencha todos os campos corretamente.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif ($idade < 1 || $idade > 120) {
        $erro = 'Idade deve ser entre 1 e 120 anos.';
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=?, idade=? WHERE id=?");
        $stmt->bind_param("ssii", $nome, $email, $idade, $id);

        if ($stmt->execute()) {
            header("Location: index.php?msg=editado");
            exit;
        } else {
            $erro = 'Erro ao atualizar. E-mail pode já estar em uso.';
        }
        $stmt->close();
    }

    // Atualiza os dados exibidos no formulário após erro
    $usuario['nome']  = $_POST['nome'];
    $usuario['email'] = $_POST['email'];
    $usuario['idade'] = $_POST['idade'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        editar
    </header>
    <div id="all">
    <h2 class="page-title">Editar Usuário</h2>
    <p class="page-subtitle">Atualize os dados do usuário abaixo.</p>
 
    <div class="user-badge"> ID: <?= $usuario['id'] ?></div>
 
 
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome"
                       value="<?= htmlspecialchars($usuario['nome']) ?>"
                       required>
            </div>
 
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($usuario['email']) ?>"
                       required>
            </div>
 
            <div class="form-group">
                <label for="idade">Idade</label>
                <input type="number" id="idade" name="idade"
                       min="1" max="120"
                       value="<?= htmlspecialchars($usuario['idade']) ?>"
                       required>
            </div>
 
            <hr class="divider">
 
            <button type="submit" class="btn btn-submit">💾 Salvar Alterações</button>
        </form>
    </div>
</div>
</body>
</html>