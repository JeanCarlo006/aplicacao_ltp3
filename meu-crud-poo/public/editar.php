<?php
require_once '../dao/ProdutoDAO.php';
require_once '../models/Produto.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$dao = new ProdutoDAO();
$produtoDados = $dao->readOne($id);

if (!$produtoDados) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto = new Produto();
    $produto->setId($id);
    $produto->setNome($_POST['nome']);
    $produto->setCategoria($_POST['categoria']);
    $produto->setQuantidade($_POST['quantidade']);

    $dao->update($produto);
    
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Item - Inventário IFTO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Item do Inventário</h2>
        <form method="POST" action="editar.php?id=<?= $id ?>">
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($produtoDados['nome']) ?>" required>

            <label for="categoria">Categoria Esportiva:</label>
            <select id="categoria" name="categoria" required>
                <option value="Futsal" <?= $produtoDados['categoria'] == 'Futsal' ? 'selected' : '' ?>>Futsal</option>
                <option value="Handebol" <?= $produtoDados['categoria'] == 'Handebol' ? 'selected' : '' ?>>Handebol</option>
                <option value="Vôlei" <?= $produtoDados['categoria'] == 'Vôlei' ? 'selected' : '' ?>>Vôlei</option>
                <option value="Ginásio Geral" <?= $produtoDados['categoria'] == 'Ginásio Geral' ? 'selected' : '' ?>>Ginásio Geral</option>
            </select>

            <label for="quantidade">Quantidade em Estoque:</label>
            <input type="number" id="quantidade" name="quantidade" value="<?= htmlspecialchars($produtoDados['quantidade']) ?>" min="0" required>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Atualizar Item</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>