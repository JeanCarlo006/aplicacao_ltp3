<?php
require_once '../dao/ProdutoDAO.php';
$dao = new ProdutoDAO();
$produtos = $dao->readAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Inventário IFTO - Paraíso do Tocantins</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Inventário da Quadra de Esportes - IFTO</h2>
        <a href="criar.php" class="btn btn-success">Adicionar Novo Item</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Produto</th>
                    <th>Categoria Esportiva</th>
                    <th>Quantidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td><?= htmlspecialchars($p['categoria']) ?></td>
                    <td><?= htmlspecialchars($p['quantidade']) ?></td>
                    <td class="actions">
                        <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-primary">Editar</a>
                        <a href="deletar.php?id=<?= $p['id'] ?>" class="btn btn-danger">Deletar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>