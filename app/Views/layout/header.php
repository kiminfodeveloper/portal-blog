<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFlow | Portal de Notícias</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen">
    <nav class="sticky top-0 z-50 glass border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <a href="/" class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">TechFlow</a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <?php foreach ($categories as $cat): ?>
                        <a href="/category/<?= $cat['slug'] ?>" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors"><?= $cat['name'] ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="flex items-center gap-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/dashboard" class="text-sm font-medium text-slate-600 hover:text-blue-600">Painel</a>
                        <a href="/logout" class="text-sm px-4 py-2 bg-slate-900 text-white rounded-full hover:bg-slate-800 transition-all">Sair</a>
                    <?php else: ?>
                        <a href="/login" class="text-sm font-medium text-slate-600 hover:text-blue-600">Login</a>
                        <a href="/register" class="text-sm px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-all shadow-lg shadow-blue-500/20">Registrar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow">
