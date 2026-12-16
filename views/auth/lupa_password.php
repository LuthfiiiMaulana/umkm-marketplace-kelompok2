<?php require_once BASE_PATH . '/views/layouts/helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= e($title ?? 'Lupa Password') ?> - SIRakyat Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= @filemtime(BASE_PATH . '/public/css/style.css') ?: 1 ?>">
</head>
<body class="auth">
<div class="auth-split">
    <div class="auth-visual">
        <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Batik%20Artisan%20Applying%20Wax%20with%20Canting%20in%20Trusmi%20Cirebon%20Indonesia.jpg?width=1200" alt="Karya pengrajin UMKM" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1606722590583-6951b5ea92ad?w=1200&h=1400&fit=crop&q=80';">
        <div class="auth-visual__text">
            <div class="auth-visual__logo">SIRakyat<small>MARKETPLACE</small></div>
            <h2>Pulihkan akses akun Anda dengan mudah.</h2>
            <p>Masukkan email terdaftar untuk membuat password baru sementara yang langsung tersimpan di akun Anda.</p>
        </div>
    </div>
    <div class="auth-panel">
        <div class="auth-card">
            <h1>Lupa Password</h1>
            <p class="lead">Masukkan email akun SIRakyat Anda untuk mendapatkan password baru.</p>

            <?php if (!empty($error)): ?><div class="alert alert--error"><?= e($error) ?></div><?php endif; ?>

            <?php if (!empty($generatedPass)): ?>
                <div class="reset-result-box">
                    <div class="reset-result-box__title">&#10003; Password Baru Berhasil Dibuat!</div>
                    <p>Password akun <b><?= e($resetEmail) ?></b> telah diperbarui di sistem. Gunakan password sementara berikut untuk masuk:</p>
                    <div class="reset-pass-row">
                        <span class="reset-pass-code" id="gen-pass-code"><?= e($generatedPass) ?></span>
                        <button type="button" class="reset-copy-btn" id="copy-gen-pass">Salin</button>
                    </div>
                    <div class="reset-tip">
                        Setelah berhasil login, Anda dapat mengganti password ini kapan saja di menu <b>Akun Saya &rarr; Pengaturan &amp; Keamanan</b>.
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/auth/login" class="btn btn--primary" style="display:block;text-align:center;width:100%">Masuk dengan Password Baru &rarr;</a>
            <?php else: ?>
                <form method="post" action="<?= BASE_URL ?>/auth/lupaPassword">
                    <input type="hidden" name="csrf" value="<?= Session::csrfToken() ?>">
                    <div class="field">
                        <label for="email">Email Terdaftar</label>
                        <input type="email" id="email" name="email" value="<?= e($resetEmail ?? '') ?>" placeholder="contoh: buyer@umkm.test" required>
                    </div>
                    <button type="submit" class="btn btn--primary">Reset &amp; Buat Password Baru</button>
                </form>
            <?php endif; ?>

            <p class="auth-alt">Sudah ingat password Anda? <a href="<?= BASE_URL ?>/auth/login">Kembali ke Masuk</a></p>
            <a class="auth-back" href="<?= BASE_URL ?>/">← Kembali ke beranda</a>
        </div>
    </div>
</div>
<script>
(function () {
    var btn = document.getElementById('copy-gen-pass');
    var code = document.getElementById('gen-pass-code');
    if (!btn || !code) return;
    btn.addEventListener('click', function () {
        var txt = code.textContent.trim();
        function ok() {
            btn.textContent = 'Tersalin ✓';
            setTimeout(function () { btn.textContent = 'Salin'; }, 1800);
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(txt).then(ok).catch(function () {
                var ta = document.createElement('textarea');
                ta.value = txt; document.body.appendChild(ta); ta.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(ta); ok();
            });
        } else {
            var ta = document.createElement('textarea');
            ta.value = txt; document.body.appendChild(ta); ta.select();
            try { document.execCommand('copy'); } catch (e) {}
            document.body.removeChild(ta); ok();
        }
    });
})();
</script>
</body>
</html>
