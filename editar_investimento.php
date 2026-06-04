<?php
session_start();
require 'conexao.php';

$conn->set_charset("utf8mb4");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql = $conn->prepare("
    SELECT *
    FROM tblInvestimentos
    WHERE investimento_id = ?
");

$sql->bind_param("i", $id);
$sql->execute();

$investimento = $sql->get_result()->fetch_assoc();

$clientes = $conn->query("
    SELECT pessoa_id, nome
    FROM tbPessoas
");

$tipos = $conn->query("
    SELECT *
    FROM tblInvestimentoTipo
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $valor = $_POST['valor'];
    $taxa = $_POST['taxa_juros'];
    $investidor = $_POST['investidor'];
    $tipo = $_POST['tipo_id'];

    $update = $conn->prepare("
        UPDATE tblInvestimentos
        SET
            valor = ?,
            taxa_juros = ?,
            investidor_id = ?,
            investimento_tipo_id = ?,
            atualizado_por = ?,
            atualizado_em = NOW()
        WHERE investimento_id = ?
    ");

    $update->bind_param(
        "ddiiii",
        $valor,
        $taxa,
        $investidor,
        $tipo,
        $_SESSION['usuario_id'],
        $id
    );

    $update->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">

    <title>Editar Investimento</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-gray-50">

<nav class="bg-indigo-700 border-b border-indigo-600 shadow-lg">

    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <a href="dashboard.php" class="flex items-center gap-3">

            <div class="bg-white/10 border border-white/20 text-white w-11 h-11 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <div>

                <h1 class="text-2xl font-black text-white">
                    Invest<span class="text-indigo-200">Finance</span>
                </h1>

                <span class="text-xs text-indigo-200 uppercase tracking-[0.2em]">
                    Investment System
                </span>

            </div>

        </a>

        <a
            href="dashboard.php"
            class="bg-white/10 hover:bg-white/20 text-white px-5 py-2 rounded-xl transition"
        >
            Voltar
        </a>

    </div>

</nav>

<main class="container mx-auto py-10 px-4">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

            <div class="bg-indigo-700 px-6 py-5 text-white">

                <h2 class="text-2xl font-bold">
                    Editar Investimento
                </h2>

                <p class="text-indigo-100 text-sm mt-1">
                    Atualize as informações do investimento
                </p>

            </div>

            <form method="POST" class="p-6 space-y-6">

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Valor
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="valor"
                        value="<?= $investimento['valor'] ?>"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3"
                    >

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Taxa de Juros
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="taxa_juros"
                        value="<?= $investimento['taxa_juros'] ?>"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3"
                    >

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cliente
                    </label>

                    <select
                        name="investidor"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3"
                    >

                        <?php while($c = $clientes->fetch_assoc()): ?>

                            <option
                                value="<?= $c['pessoa_id'] ?>"
                                <?= $c['pessoa_id'] == $investimento['investidor_id'] ? 'selected' : '' ?>
                            >
                                <?= $c['nome'] ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tipo de Ativo
                    </label>

                    <select
                        name="tipo_id"
                        required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3"
                    >

                        <?php while($t = $tipos->fetch_assoc()): ?>

                            <option
                                value="<?= $t['investimento_tipo_id'] ?>"
                                <?= $t['investimento_tipo_id'] == $investimento['investimento_tipo_id'] ? 'selected' : '' ?>
                            >
                                <?= $t['descricao'] ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="flex justify-end gap-3 pt-4">

                    <a
                        href="dashboard.php"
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