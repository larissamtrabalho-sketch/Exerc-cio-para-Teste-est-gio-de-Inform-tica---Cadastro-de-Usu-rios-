<?php
require 'conexao.php';

$erro = '';
$sucesso = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);

    if(empty($nome) || empty($email) || $idade <= 0){
        $erro = 'Preencha todos os campos corretamente.';
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erro = 'E-mail inválido.';
    }elseif ($idade < 1 || $idade > 120){
        $erro = 'Idade deve ser entre 1 e 120 anos.';
    }else{
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, idade) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nome, $email, $idade);

        if ($stmt->execute()){
            header("Location: index.php?msg=criado");
            exit;
        }else{
            $erro = 'Erro ao salvar. E-mail já cadastrado ou erro no banco.';
        }
        $stmt->close();
    }
    
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
<header>
<h3> criar conta</h3>
</header>
<div id="all">
<div id="UsuarioNovo">
<h2 class="NovoUsuario">Novo Usuário</h2>
     <p class="subTitulo">Preencha os dados para cadastrar um novo usuário.</p><div>
     <div class="form-card">
     <form method="POST">
     <div class="form-group">
     <label for="nome">Nome completo</label>
     <input type="text" id="nome" name="nome"
        placeholder="Ex: João Silva"
        value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
 required>
</div>
 
<div class="form-group">
     <label for="email">E-mail</label>
     <input type="email" id="email" name="email"
     placeholder="Ex: joao@email.com"
     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
     required>
</div>
 
<div class="form-group">
    <label for="idade">Idade</label>
    <input type="number" id="idade" name="idade"
    placeholder="Ex: 25"
    min="1" max="120"
    value="<?= htmlspecialchars($_POST['idade'] ?? '') ?>"
    required>
</div>
 
            <hr class="divider">
 
            <button type="submit" class="btn btn-submit">✅ Cadastrar Usuário</button>
        </form>
    </div>

   </div>
</div>  
</body>
</html>