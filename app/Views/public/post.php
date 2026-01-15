<?php require_once __DIR__ . '/../layout/header.php'; ?>

<article class="max-w-4xl mx-auto px-4 py-16">
    <header class="mb-12">
        <div class="flex items-center gap-2 mb-6">
            <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider"><?= $post['category_name'] ?></span>
            <span class="text-slate-400 text-sm italic">• <?= date('d de M, Y', strtotime($post['created_at'])) ?></span>
        </div>
        <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight"><?= $post['title'] ?></h1>
        <div class="mt-8 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white font-bold">
                <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
            </div>
            <div>
                <p class="text-slate-900 font-semibold"><?= $post['author_name'] ?></p>
                <p class="text-slate-500 text-sm">Editor de Tecnologia</p>
            </div>
        </div>
    </header>

    <?php if ($post['image']): ?>
        <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
            <img src="/uploads/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" class="w-full h-auto">
        </div>
    <?php endif; ?>

    <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-relaxed space-y-6">
        <?= nl2br($post['content']) ?>
    </div>

    <div class="mt-20 pt-8 border-t border-slate-200">
        <a href="/" class="text-blue-600 font-semibold flex items-center gap-2 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Voltar para as notícias
        </a>
    </div>
</article>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
