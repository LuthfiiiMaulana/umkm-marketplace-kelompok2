<?php require BASE_PATH . '/views/layouts/header.php'; ?>
<main class="container page">
    <section class="card recommend">
        <div class="recommend__head">
            <h2><?= e($heading) ?></h2>
            <a href="<?= BASE_URL ?>/" class="link-red">Kembali ke beranda</a>
        </div>
        <?php if ($products): ?>
            <div class="product-grid">
                <?php foreach ($products as $p): include BASE_PATH . '/views/layouts/product_card.php'; endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Produk tidak ditemukan.</p>
        <?php endif; ?>
    </section>
</main>
<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
