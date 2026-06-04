<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$delete = $conn->prepare("
    DELETE FROM tblInvestimentos
    WHERE investimento_id = ?
");

$delete->bind_param("i", $id);

$delete->execute();

header("Location: dashboard.php");
exit;
?>