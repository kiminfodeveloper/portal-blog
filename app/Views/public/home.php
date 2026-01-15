<?php require_once __DIR__ . '/../layout/header.php'; ?>

<section class="max-w-7xl mx-auto px-4 py-12">
    <div class="mb-12">
        <?php if (isset($currentCategory)): ?>
            <h1 class="text-4xl font-bold mb-2">Notícias sobre <span class="text-blue-600"><?= $currentCategory['name'] ?></span></h1>
            <p class="text-slate-500">Acompanhe as últimas atualizações do setor.</p>
        <?php else: ?>
            <h1 class="text-5xl font-extrabold mb-4 tracking-tight">O futuro da tecnologia <br><span class="text-blue-600">em suas mãos.</span></h1>
            <p class="text-slate-500 text-lg max-w-2xl">Notícias, análises e tendências sobre o mundo digital com uma curadoria exclusiva para profissionais e entusiastas.</p>
        <?php endif; ?>
    </div>

    <?php if (empty($posts)): ?>
        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-300">
            <p class="text-slate-400">Nenhuma notícia encontrada no momento.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($posts as $post): ?>
                <article class="group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:border-blue-100 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300">
                    <a href="/post/<?= $post['slug'] ?>">
                        <div class="aspect-video overflow-hidden">
                            <?php if ($post['image']): ?>
                                <img src="/uploads/<?= $post['image'] ?>" alt="<?= $post['title'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">Sem Imagem</div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-widest"><?= $post['category_name'] ?></span>
                            <h2 class="text-xl font-bold mt-2 group-hover:text-blue-600 transition-colors"><?= $post['title'] ?></h2>
                            <p class="text-slate-500 text-sm mt-3 line-clamp-2"><?= strip_tags($post['content']) ?></p>
                            <div class="mt-6 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-900 flex items-center justify-center text-white text-[10px] font-bold">
                                    <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
                                </div>
                                <div class="text-xs text-slate-400">
                                    <span class="block font-medium text-slate-800"><?= $post['author_name'] ?></span>
                                    <span><?= date('d M, Y', strtotime($post['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="mt-16 flex justify-center gap-2">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="w-10 h-10 flex items-center justify-center rounded-lg <?= $i === $currentPage ? 'bg-blue-600 text-white' : 'bg-white border text-slate-600 hover:border-blue-600' ?> transition-colors">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
