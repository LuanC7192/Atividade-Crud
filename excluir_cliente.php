<?php
session_start();
require 'conexao.php';

if(!isset($_SESSION['usuario_id'])) {
    header("location: index.php");
    exit;
}

$id = $_GET['id'];

$verifica = $conn->prepare("SELECT COUNT(*) AS total FROM tblInvestimentos WHERE investidor_id = ?");

$verifica->bind_param("i", $id);
$verifica->execute();

$resultado = $verifica->get_result()->fetch_assoc();

$total = $resultado['total'];

if($resultado['total'] > 0 && !isset($_GET['confirmar'])) {
    echo "
    <script>
        const confirmar = confirm('Este cliente possui investimentos vinculados, Se continuar, todos os investimentos serão deletados. Deseja Continuar?');

        if(confirmar) {
            window.location.href='excluir_cliente.php?id=$id&confirmar=1'
        } else {
            window.location.href='clientes.php'    
        }
    </script>
    ";

    exit;
}

// Deletar os investimento tudo ligado ao cliente
$deleteInvestimos = $conn->prepare("DELETE FROM tblInvestimentos WHERE investidor_id = ?");
$deleteInvestimos->bind_param("i", $id);
$deleteInvestimos->execute();


// Vai deletar o cadastro do cliente
$deleteCliente = $conn->prepare("DELETE FROM tbPessoas WHERE pessoa_id = ?");
$deleteCliente->bind_param("i", $id);
$deleteCliente->execute();

header("Location: clientes.php");
exit;
?>