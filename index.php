<?php
require 'conexao.php';

$resultado = $conn->query("SELECT * FROM usuarios ORDER BY criado_em DESC");
?>
  <?php
        $total = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
        $media = $conn->query("SELECT AVG(idade) as media FROM usuarios")->fetch_assoc()['media'];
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
         Usuários cadastrados
        </header>
<div id="all">
          <h2 class="page-title">Usuários</h2>
    <p class="page-subtitle">Gerencie todos os usuários cadastrados no sistema.</p>
        <div class="stats">
        <div class="stat-card">
            <div class="stat-label"><h4>Total de Usuários</h4></div>
            <div class="stat-value"><?= $total ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><h4>Média de Idade</h4></div>
            <div class="stat-value"><?= $media ? round($media) : '—' ?></div>
        </div>
    </div>
     <div class="table-wrap">
        <div class="table-header">
            <h2>Lista de Usuários</h2>
            <span style="color:var(--muted);font-size:0.85rem"><?= $total ?> registros</span>
        </div>
 
        <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                   
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Idade</th>
                    <th>Cadastrado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge-id">#<?= $row['id'] ?></span></td>
                    <td><strong>#<?= htmlspecialchars($row['nome']) ?> </strong></td>
                    <td class="email-cell"><span><?= htmlspecialchars($row[ 'email']) ?></td>
                    <td><span class="age-badge"#><?= $row['idade'] ?> anos</span></td>
                    <td style="color:var(--muted);font-size:0.85rem">
                        <?= date('d/m/Y H:i', strtotime($row['criado_em'])) ?>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-edit">✏️ Editar</a>
                            <a href="excluir.php?id=<?= $row['id'] ?>"
                               class="btn btn-delete"
                               onclick="return confirm('Tem certeza que deseja excluir <?= htmlspecialchars($row['nome']) ?>?')">
                                Excluir
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">
            <div class="empty-icon">👥</div>
            <h3>Nenhum usuário cadastrado</h3>
            <p>Clique em "Novo Usuário" para começar.</p>
        </div>
        <?php endif; ?>
    </div>
        </div>
 
 
</body>
</html>