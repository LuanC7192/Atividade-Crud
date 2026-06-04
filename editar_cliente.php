<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM tbPessoas WHERE pessoa_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$cliente = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $nascimento = $_POST['nascimento'];
    $telefone = $_POST['telefone'];

    $update = $conn->prepare("
        UPDATE tbPessoas
        SET
            nome = ?,
            cpf = ?,
            nascimento = ?,
            telefone = ?,
            atualizado_por = ?,
            atualizado_em = NOW()
        WHERE pessoa_id = ?
    ");

    $update->bind_param(
        "ssssii",
        $nome,
        $cpf,
        $nascimento,
        $telefone,
        $_SESSION['usuario_id'],
        $id
    );

    $update->execute();

    header("Location: clientes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Cliente</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-gray-100 min-h-screen">

<nav class="bg-indigo-700 border-b border-indigo-600 shadow-lg">

    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <a
            href="dashboard.php"
            class="flex items-center gap-3 group"
        >

            <div class="bg-white/10 border border-white/20 text-white w-11 h-11 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:scale-105 transition">
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <div class="leading-tight">

                <h1 class="text-2xl font-black tracking-tight text-white">
                    Invest<span class="text-indigo-200">Finance</span>
                </h1>

                <span class="text-xs text-indigo-200 uppercase tracking-[0.2em]">
                    Investment System
                </span>

            </div>

        </a>

        <div class="flex items-center gap-3">

            <a
                href="dashboard.php"
                class="px-4 py-2 rounded-xl text-indigo-100 hover:bg-white/10 hover:text-white transition font-medium"
            >
                <i class="fa-solid fa-chart-pie mr-2"></i>
                Dashboard
            </a>

            <a
                href="usuarios.php"
                class="px-4 py-2 rounded-xl text-indigo-100 hover:bg-white/10 hover:text-white transition font-medium"
            >
                <i class="fa-solid fa-users mr-2"></i>
                Usuários
            </a>

            <a
                href="clientes.php"
                class="px-4 py-2 rounded-xl text-indigo-100 hover:bg-white/10 hover:text-white transition font-medium"
            >
                <i class="fa-solid fa-user-group mr-2"></i>
                Clientes
            </a>

            <div class="h-8 w-px bg-indigo-500 mx-2"></div>

            <div class="flex items-center gap-3 bg-white/10 border border-white/10 px-4 py-2 rounded-xl backdrop-blur-sm">

                <div class="bg-white/20 text-white w-9 h-9 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="leading-tight">

                    <p class="text-sm font-semibold text-white">
                        <?= $_SESSION['usuario_nome'] ?>
                    </p>

                    <span class="text-xs text-indigo-200">
                        Usuário logado
                    </span>

                </div>

            </div>

            <a
                href="logout.php"
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-xl transition font-semibold shadow-sm"
            >
                <i class="fa-solid fa-right-from-bracket mr-2"></i>
                Sair
            </a>

        </div>

    </div>

</nav>

<main class="container mx-auto py-10 px-4">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

            <div class="bg-indigo-700 px-6 py-5 text-white">

                <h2 class="text-2xl font-bold">
                    Editar Cliente
                </h2>

                <p class="text-indigo-100 text-sm mt-1">
                    Atualize as informações do cliente
                </p>

            </div>

            <form method="POST" class="p-6 space-y-6">

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome Completo
                    </label>

                    <input
                        type="text"
                        name="nome"
                        value="<?= $cliente['nome'] ?>"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        CPF
                    </label>

                    <input
                        type="text"
                        name="cpf"
                        value="<?= $cliente['cpf'] ?>"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Data de Nascimento
                        </label>

                        <input
                            type="date"
                            name="nascimento"
                            value="<?= $cliente['nascimento'] ?>"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Telefone
                        </label>

                        <input
                            type="text"
                            name="telefone"
                            value="<?= $cliente['telefone'] ?>"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >

                    </div>

                </div>

                <div class="flex justify-end gap-3 pt-4">

                    <a
                        href="clientes.php"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl transition font-semibold"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl transition font-semibold"
                    >
                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Salvar Alterações
                    </button>

                </div>

            </form>

        </div>

    </div>

</main>

</body>
</html>