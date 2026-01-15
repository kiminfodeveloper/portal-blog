<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Autor | TechFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 min-h-screen text-white p-6 sticky top-0 hidden md:block">
            <a href="/" class="text-2xl font-bold block mb-10">TechFlow</a>
            <nav class="space-y-2">
                <a href="/dashboard" class="block py-3 px-4 bg-blue-600 rounded-xl font-medium">Dashboard</a>
                <a href="/dashboard/create" class="block py-3 px-4 hover:bg-slate-800 rounded-xl font-medium transition-colors">Novo Post</a>
                <a href="/" class="block py-3 px-4 hover:bg-slate-800 rounded-xl font-medium transition-colors">Ver Site</a>
                <div class="pt-10">
                    <a href="/logout" class="block py-3 px-4 text-slate-400 hover:text-white transition-colors">Sair</a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-grow p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Bem-vindo, <?= $_SESSION['user_name'] ?></h1>
                    <p class="text-slate-500">Gerencie suas notícias e publicações.</p>
                </div>
                <a href="/dashboard/create" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-500/30">
                    + Criar Notícia
                </a>
            </header>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-bold text-slate-600">Título</th>
                            <th class="px-6 py-4 text-sm font-bold text-slate-600">Categoria</th>
                            <th class="px-6 py-4 text-sm font-bold text-slate-600">Data</th>
                            <th class="px-6 py-4 text-sm font-bold text-slate-600 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($posts as $post): ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <?php if ($post['image']): ?>
                                            <img src="/uploads/<?= $post['image'] ?>" class="w-10 h-10 rounded-lg object-cover">
                                        <?php else: ?>
                                            <div class="w-10 h-10 rounded-lg bg-slate-100"></div>
                                        <?php endif; ?>
                                        <span class="font-semibold text-slate-800"><?= $post['title'] ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600"><?= $post['category_name'] ?></td>
                                <td class="px-6 py-4 text-sm text-slate-600"><?= date('d/m/Y', strtotime($post['created_at'])) ?></td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="/dashboard/edit/<?= $post['id'] ?>" class="inline-block px-3 py-1 bg-amber-50 text-amber-600 rounded-md font-bold text-xs hover:bg-amber-100 transition-colors">Editar</a>
                                    <a href="/dashboard/delete/<?= $post['id'] ?>" onclick="return confirm('Tem certeza?')" class="inline-block px-3 py-1 bg-red-50 text-red-600 rounded-md font-bold text-xs hover:bg-red-100 transition-colors">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400">Você ainda não publicou nenhuma notícia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
