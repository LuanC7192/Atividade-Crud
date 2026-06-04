<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cadastro de Investimentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        <div class="bg-white border border-gray-100 shadow-xl rounded-2xl overflow-hidden">
            <div class="bg-indigo-700 px-8 py-6 text-white">
                <h1 class="text-2xl font-bold tracking-tight">Invest<span class="text-indigo-200">Finance</span></h1>
                <p class="text-indigo-100 text-sm mt-1">Acesso ao sistema de investimentos</p>
            </div>

            <div class="p-8">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-right-to-bracket text-indigo-600"></i>
                    Login
                </h2>

                <?php if(isset($_GET['erro'])): ?>
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        Login ou senha inválidos!
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['sucesso'])): ?>
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        Conta criada com sucesso! Faça login abaixo.
                    </div>
                <?php endif; ?>

                <form action="auth.php" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Login</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-regular fa-user"></i>
                            </span>
                            <input
                                type="text"
                                name="login"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                placeholder="Seu usuário"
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
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                placeholder="Sua senha"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200"
                    >
                        Entrar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Não tem uma conta?
                    <a href="registro.php" class="font-medium text-indigo-600 hover:text-indigo-700">
                        Cadastre-se aqui
                    </a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>