<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema de Investimentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        <div class="bg-white border border-gray-100 shadow-xl rounded-2xl overflow-hidden">
            <div class="bg-indigo-700 px-8 py-6 text-white">
                <h1 class="text-2xl font-bold tracking-tight">Invest<span class="text-indigo-200">Finance</span></h1>
                <p class="text-indigo-100 text-sm mt-1">Crie sua conta para acessar o sistema</p>
            </div>

            <div class="p-8">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-indigo-600"></i>
                    Criar Nova Conta
                </h2>

                <form action="registro_action.php" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-regular fa-id-card"></i>
                            </span>
                            <input
                                type="text"
                                name="nome"
                                placeholder="Seu nome"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Login (Usuário)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-regular fa-user"></i>
                            </span>
                            <input
                                type="text"
                                name="login"
                                placeholder="Ex: luan.dev"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="senha"
                                placeholder="Mínimo 6 caracteres"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200"
                    >
                        Cadastrar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Já tem conta?
                    <a href="login.php" class="font-medium text-indigo-600 hover:text-indigo-700">
                        Faça login
                    </a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>