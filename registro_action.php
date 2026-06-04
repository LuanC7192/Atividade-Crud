<?php
require 'conexao.php';

$nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$login = filter_input(INPUT_POST, 'login', FILTER_SANITIZE_SPECIAL_CHARS);
$senha = $_POST['senha'];

if ($nome && $login && $senha) {
    // 1. Verifica se o login já existe
    $sqlCheck = $conn->prepare("SELECT usuario_id FROM tbUsuarios WHERE login = ?");
    $sqlCheck->bind_param("s", $login);
    $sqlCheck->execute();
    
    if ($sqlCheck->get_result()->num_rows > 0) {
        die("Erro: Este login já está em uso.");
    }

    // 2. Criptografa a senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // 3. Insere no banco
    $sqlInsert = $conn->prepare("INSERT INTO tbUsuarios (nome, login, senha) VALUES (?, ?, ?)");
    $sqlInsert->bind_param("sss", $nome, $login, $hash);

    if ($sqlInsert->execute()) {
        header("Location: login.php?sucesso=1");
        exit;
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }
} else {
    header("Location: registro.php");
    exit;
}