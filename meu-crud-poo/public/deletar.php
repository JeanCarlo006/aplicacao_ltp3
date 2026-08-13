<?php
require_once '../dao/ProdutoDAO.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $dao = new ProdutoDAO();
    $dao->delete($id);
}

header("Location: index.php");
exit;
?>