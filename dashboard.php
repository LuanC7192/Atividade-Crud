<?php
session_start();
require 'conexao.php';

$conn->set_charset("utf8mb4");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit;
}

// Lógica de Inserção de Investimento
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'criar') {

    $valor = $_POST['valor'];
    $taxa = $_POST['taxa_juros'];
    $investidor = $_POST['investidor'];
    $tipo = $_POST['tipo_id'];
    $usuario = $_SESSION['usuario_id'];

    $sql = "
        INSERT INTO tblInvestimentos 
        (
            valor,
            taxa_juros,
            data_investimento,
            investidor_id,
            investimento_tipo_id,
            atualizado_por
        ) 
        VALUES (?, ?, NOW(), ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ddiii",
        $valor,
        $taxa,
        $investidor,
        $tipo,
        $usuario
    );

    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}

// Consultas
$investimentos = $conn->query("
    SELECT 
        i.*, 
        p.nome as cliente_nome, 
        t.descricao as tipo_desc, 
        u.nome as usuario_nome 
    FROM tblInvestimentos i 
    JOIN tbPessoas p 
        ON p.pessoa_id = i.investidor_id 
    JOIN tblInvestimentoTipo t 
        ON t.investimento_tipo_id = i.investimento_tipo_id
    LEFT JOIN tbUsuarios u 
        ON u.usuario_id = i.atualizado_por
");

$clientes = $conn->query("
    SELECT pessoa_id, nome 
    FROM tbPessoas
");

$tipos = $conn->query("
    SELECT * 
    FROM tblInvestimentoTipo
");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>InvestFinance - Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-gray-50 font-sans">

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

    <section class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-100">

        <h2 class="text-xl font-semibold mb-6 text-gray-800 flex items-center">
            <i class="fa-solid fa-plus-circle mr-2 text-indigo-600"></i>
            Novo Investimento
        </h2>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <input type="hidden" name="acao" value="criar">

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Valor (R$)
                </label>

                <input
                    name="valor"
                    type="number"
                    step="0.01"
                    class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-indigo-500 focus:border-indigo-500 border"
                    required
                >

            </div>

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Taxa Juros (%)
                </label>

                <input
                    name="taxa_juros"
                    type="number"
                    step="0.01"
                    class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-indigo-500 focus:border-indigo-500 border"
                    required
                >

            </div>

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cliente
                </label>

                <select
                    name="investidor"
                    class="w-full border-gray-300 rounded-lg p-2.5 border"
                    required
                >

                    <option value="">Selecione...</option>

                    <?php while($c = $clientes->fetch_assoc()): ?>

                        <option value="<?= $c['pessoa_id'] ?>">
                            <?= $c['nome'] ?>
                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tipo de Ativo
                </label>

                <select
                    name="tipo_id"
                    class="w-full border-gray-300 rounded-lg p-2.5 border"
                    required
                >

                    <option value="">Selecione...</option>

                    <?php while($t = $tipos->fetch_assoc()): ?>

                        <option value="<?= $t['investimento_tipo_id'] ?>">
                            <?= $t['descricao'] ?>
                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <div class="md:col-span-4 flex justify-end">

                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-8 rounded-lg transition duration-300 shadow-md"
                >
                    Salvar Investimento
                </button>

            </div>

        </form>

    </section>

    <section class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">

        <div class="p-6 bg-gray-50 border-b border-gray-100 flex justify-between items-center">

            <h2 class="text-xl font-semibold text-gray-800">
                Relatório de Carteira
            </h2>

            <span class="text-sm bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-medium">
                <?= $investimentos->num_rows ?> registros encontrados
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead>

                    <tr class="text-gray-600 text-sm uppercase bg-gray-50">

                        <th class="p-4 font-semibold">ID</th>
                        <th class="p-4 font-semibold">Cliente</th>
                        <th class="p-4 font-semibold">Tipo</th>
                        <th class="p-4 font-semibold">Valor</th>
                        <th class="p-4 font-semibold">Taxa</th>
                        <th class="p-4 font-semibold">Data</th>
                        <th class="p-4 font-semibold">Atualizado Por</th>
                        <th class="p-4 font-semibold text-center">Ações</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    <?php while($row = $investimentos->fetch_assoc()): ?>

                        <tr class="hover:bg-indigo-50 transition">

                            <td class="p-4 text-gray-500 font-mono text-sm">
                                #<?= $row['investimento_id'] ?>
                            </td>

                            <td class="p-4 font-medium text-gray-800">
                                <?= $row['cliente_nome'] ?>
                            </td>

                            <td class="p-4">

                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded font-bold uppercase">
                                    <?= $row['tipo_desc'] ?>
                                </span>

                            </td>

                            <td class="p-4 font-semibold text-gray-900">
                                R$ <?= number_format($row['valor'], 2, ',', '.') ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?= $row['taxa_juros'] ?>%
                            </td>

                            <td class="p-4 text-gray-500 text-sm">
                                <?= date('d/m/Y', strtotime($row['data_investimento'])) ?>
                            </td>

                            <td class="p-4">

                                <div class="flex flex-col">

                                    <span class="text-sm text-gray-700 italic">
                                        <?= $row['usuario_nome'] ?>
                                    </span>

                                    <span class="text-xs text-gray-400">
                                        <?= date('d/m/y H:i', strtotime($row['atualizado_em'])) ?>
                                    </span>

                                </div>

                            </td>

                            <td class="p-4">

                                <div class="flex justify-center gap-2">

                                    <a
                                        href="editar_investimento.php?id=<?= $row['investimento_id'] ?>"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <a
                                        href="excluir_investimento.php?id=<?= $row['investimento_id'] ?>"
                                        onclick="return confirm('Deseja excluir este investimento?')"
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