<?php
$host = "savir071bd.vpshost12372.mysql.dbaas.com.br";
$user = "savir071bd";
$pass = "savir071#BD";
$dbname = "savir071bd";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>