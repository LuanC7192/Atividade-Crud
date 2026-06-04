<?php
session_start();
require 'conexao.php';

$login = $_POST['login'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM tbUsuarios WHERE login = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    // Verifica a senha criptografada
    if (password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['usuario_id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header("Location: dashboard.php");
        exit;
    }
}

header("Location: login.php?erro=1");
exit;