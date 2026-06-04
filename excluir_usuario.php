<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = 'DELETE FROM tbUsuarios WHERE usuario_id = ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);

$stmt->execute();

header("Location: usuarios.php");
exit;