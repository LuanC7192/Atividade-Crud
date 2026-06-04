<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $nascimento = $_POST['nascimento'];
    $telefone = $_POST['telefone'];
    $usuario = $_SESSION['usuario_id'];

    $sql = "INSERT INTO tbPessoas (nome, cpf, nascimento, telefone, atualizado_por, atualizado_em) VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nome, $cpf, $nascimento, $telefone, $usuario);
    
    if ($stmt->execute()) {
        $mensagem = "Cliente cadastrado com sucesso!";
    }
}

$clientes_lista = $conn->query("SELECT * FROM tbPessoas ORDER BY pessoa_id DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Clientes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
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

    <main class="container mx-auto py-8 px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
    <!-- Incluir Cadastro -->
        <section class="bg-white p-6 rounded-xl shadow-md h-fit border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Cadastrar Novo Cliente</h2>
            <?php if($mensagem): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm font-medium"><?= $mensagem ?></div>
            <?php endif; ?>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nome Completo</label>
                    <input name="nome" type="text" class="w-full border rounded-lg p-2 mt-1 focus:ring-indigo-500 border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">CPF</label>
                    <input name="cpf" type="text" placeholder="000.000.000-00" class="w-full border rounded-lg p-2 mt-1 border-gray-300" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nascimento</label>
                        <input name="nascimento" type="date" class="w-full border rounded-lg p-2 mt-1 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input name="telefone" type="text" class="w-full border rounded-lg p-2 mt-1 border-gray-300">
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition">
                    Cadastrar Cliente
                </button>
            </form>
        </section>

        <section class="lg:col-span-2 bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">

    <div class="p-6 border-b bg-gray-50">
        <h2 class="text-xl font-bold text-gray-800">
            Clientes Ativos
        </h2>
    </div>

    <ul class="divide-y divide-gray-100">

         <!-- listar Cadastro -->
        <?php while($p = $clientes_lista->fetch_assoc()): ?>
            <li class="p-4 flex justify-between items-center hover:bg-gray-50 transition">
                <div>
                    <p class="font-bold text-gray-800">
                        <?= $p['nome'] ?>
                    </p>

                    <p class="text-xs text-gray-500 uppercase tracking-widest">
                        CPF: <?= $p['cpf'] ?>
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        <?= $p['telefone'] ?>
                    </p>
                </div>

                <div class="flex items-center gap-2">

                    <a
                        href="editar_cliente.php?id=<?= $p['pessoa_id'] ?>"
                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition"
                    >
                        <i class="fa-solid fa-pen"></i>
                    </a>

                    <a
                        href="excluir_cliente.php?id=<?= $p['pessoa_id'] ?>"
                        onclick="return confirm('Deseja excluir este cliente?')"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition"
                    >
                        <i class="fa-solid fa-trash"></i>
                    </a>

                </div>

            </li>

        <?php endwhile; ?>

    </ul>

</section>
    </main>
</body>
</html>