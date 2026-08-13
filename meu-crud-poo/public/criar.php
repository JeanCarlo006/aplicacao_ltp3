<?php
require_once '../dao/ProdutoDAO.php';
require_once '../models/Produto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto = new Produto();
    $produto->setNome($_POST['nome']);
    $produto->setCategoria($_POST['categoria']);
    $produto->setQuantidade($_POST['quantidade']);

    $dao = new ProdutoDAO();
    $dao->create($produto);
    
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Item - Inventário IFTO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Adicionar Item ao Inventário</h2>
        <form method="POST" action="criar.php">
            <label for="nome">Nome do Produto (Ex: Bola, Uniforme, Rede):</label>
            <input type="text" id="nome" name="nome" required>

            <label for="categoria">Categoria Esportiva:</label>
            <select id="categoria" name="categoria" required>
                <option value="Futsal">Futsal</option>
                <option value="Handebol">Handebol</option>
                <option value="Vôlei">Vôlei</option>
                <option value="Ginásio Geral">Ginásio Geral</option>
            </select>

            <label for="quantidade">Quantidade em Estoque:</label>
            <input type="number" id="quantidade" name="quantidade" min="0" required>

            <div class="actions">
                <button type="submit" class="btn btn-success">Salvar Item</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>