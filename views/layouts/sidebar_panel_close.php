        </div><!-- /.sp-content -->
    </div><!-- /.sp-main -->
</div><!-- /.sp-shell -->

<!-- Bottom Navigation Panel Penjual khusus Mobile -->
<nav class="sp-mobile-nav" aria-label="Navigasi Mobile Penjual">
    <a href="<?= BASE_URL ?>/penjual" class="sp-mnav <?= ($activeMenu ?? '') === 'dashboard' ? 'is-active' : '' ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Dashboard</span>
    </a>
    <a href="<?= BASE_URL ?>/penjual/produk" class="sp-mnav <?= ($activeMenu ?? '') === 'produk' ? 'is-active' : '' ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        <span>Produk</span>
    </a>
    <a href="<?= BASE_URL ?>/penjual/pesanan" class="sp-mnav <?= ($activeMenu ?? '') === 'pesanan' ? 'is-active' : '' ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <span>Pesanan</span>
    </a>
    <a href="<?= BASE_URL ?>/penjual/saldo" class="sp-mnav <?= ($activeMenu ?? '') === 'saldo' ? 'is-active' : '' ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        <span>Saldo</span>
    </a>
    <a href="<?= BASE_URL ?>/penjual/profil" class="sp-mnav <?= ($activeMenu ?? '') === 'profil' ? 'is-active' : '' ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"/><path d="M9 21v-6h6v6"/></svg>
        <span>Toko</span>
    </a>
</nav>

<script>
(function () {
    // Toggle Sidebar Mobile Drawer
    var burger = document.getElementById('sp-burger');
    var sidebar = document.getElementById('sp-sidebar');
    var backdrop = document.getElementById('sp-backdrop');
    var closeBtn = document.getElementById('sp-close-mobile');
    function openNav() {
        if (sidebar) sidebar.classList.add('is-open');
        if (backdrop) backdrop.classList.add('is-open');
    }
    function closeNav() {
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    }
    if (burger) burger.addEventListener('click', openNav);
    if (backdrop) backdrop.addEventListener('click', closeNav);
    if (closeBtn) closeBtn.addEventListener('click', closeNav);
})();
</script>
</body>
</html>
