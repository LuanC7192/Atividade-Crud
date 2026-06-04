<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuarios = $conn->query("
    SELECT 
        u.*,
        au.nome AS atualizado_por_nome
    FROM tbUsuarios u
    LEFT JOIN tbUsuarios au 
        ON au.usuario_id = u.atualizado_por
    ORDER BY u.usuario_id DESC
");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>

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

<main class="container mx-auto py-8 px-4">

    <section class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

        <div class="p-6 border-b bg-gray-50 flex justify-between items-center">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Usuários Cadastrados
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Gerencie os usuários do sistema
                </p>
            </div>

            <span class="bg-indigo-100 text-indigo-700 text-sm px-4 py-2 rounded-full font-semibold">
                <?= $usuarios->num_rows ?> usuários
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-indigo-50 text-indigo-700 uppercase text-sm">

                    <tr>

                        <th class="p-4 text-left">ID</th>
                        <th class="p-4 text-left">Nome</th>
                        <th class="p-4 text-left">Login</th>
                        <th class="p-4 text-left">Atualizado em</th>
                        <th class="p-4 text-left">Atualizado por</th>
                        <th class="p-4 text-center">Ações</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    <?php while($u = $usuarios->fetch_assoc()): ?>

                        <tr class="hover:bg-indigo-50 transition">

                            <td class="p-4 text-gray-500 font-mono">
                                #<?= $u['usuario_id'] ?>
                            </td>

                            <td class="p-4 font-semibold text-gray-800">
                                <?= $u['nome'] ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?= $u['login'] ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?= $u['atualizado_em']
                                    ? date('d/m/Y H:i', strtotime($u['atualizado_em']))
                                    : '-' ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?= $u['atualizado_por_nome'] ?? '-' ?>
                            </td>

                            <td class="p-4">

                                <div class="flex justify-center gap-2">

                                    <a
                                        href="editar_usuario.php?id=<?= $u['usuario_id'] ?>"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <a
                                        href="excluir_usuario.php?id=<?= $u['usuario_id'] ?>"
                                        onclick="return confirm('Deseja excluir este usuário?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>