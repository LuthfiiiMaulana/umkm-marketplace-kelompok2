// ---------- 1. Hero Banner Carousel (Auto-slide 4s, Arrows, Dots & Touch Swipe) ----------
(function () {
    var carousel = document.getElementById('hero-carousel');
    var track = document.getElementById('hero-track');
    if (!carousel || !track) return;

    var slides = track.querySelectorAll('.hero-slide');
    var dots = carousel.querySelectorAll('[data-slide-to]');
    var prevBtn = document.getElementById('hero-prev');
    var nextBtn = document.getElementById('hero-next');
    var total = slides.length;
    if (total <= 1) return;

    var current = 0;
    var timer = null;
    var touchStartX = 0;
    var touchDeltaX = 0;

    function goTo(idx) {
        current = (idx + total) % total;
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
        dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
    }

    function startAuto() {
        stopAuto();
        timer = setInterval(function () { goTo(current + 1); }, 4000);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); startAuto(); });

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(dot.getAttribute('data-slide-to'), 10) || 0);
            startAuto();
        });
    });

    carousel.addEventListener('mouseenter', stopAuto);
    carousel.addEventListener('mouseleave', startAuto);

    // Touch swipe di layar HP/tablet
    carousel.addEventListener('touchstart', function (ev) {
        if (!ev.touches || !ev.touches.length) return;
        touchStartX = ev.touches[0].clientX;
        touchDeltaX = 0;
        stopAuto();
    }, { passive: true });

    carousel.addEventListener('touchmove', function (ev) {
        if (!ev.touches || !ev.touches.length) return;
        touchDeltaX = ev.touches[0].clientX - touchStartX;
    }, { passive: true });

    carousel.addEventListener('touchend', function () {
        if (Math.abs(touchDeltaX) > 42) {
            goTo(touchDeltaX < 0 ? current + 1 : current - 1);
        }
        touchDeltaX = 0;
        startAuto();
    });

    startAuto();
})();

// ---------- 2. Hitung Mundur "Promo Hari Ini" (Real-time) ----------
(function () {
    var el = document.getElementById('countdown');
    if (!el) return;
    var parts = (el.getAttribute('data-start') || '02:14:09').split(':');
    var remaining = (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
    function pad(n) { return String(n).padStart(2, '0'); }
    function render() {
        var h = Math.floor(remaining / 3600), m = Math.floor((remaining % 3600) / 60), s = remaining % 60;
        el.textContent = pad(h) + ' : ' + pad(m) + ' : ' + pad(s);
    }
    render();
    setInterval(function () {
        remaining = remaining > 0 ? remaining - 1 : 24 * 3600 - 1;
        render();
    }, 1000);
})();

// ---------- 3. Filter Kategori Pill Kapsul Instan ----------
(function () {
    var bar = document.getElementById('cat-bar');
    if (!bar) return;
    var pills = bar.querySelectorAll('.cat-pill');

    function applyFilter(slug) {
        pills.forEach(function (p) {
            p.classList.toggle('is-active', (p.getAttribute('data-category') || '') === slug);
        });
        document.querySelectorAll('[data-filter-grid]').forEach(function (grid) {
            var visible = 0;
            grid.querySelectorAll('.product-card').forEach(function (card) {
                var show = !slug || card.getAttribute('data-category') === slug;
                card.hidden = !show;
                if (show) visible++;
            });
            var empty = grid.querySelector('[data-empty]');
            if (empty) empty.hidden = visible > 0;
        });
    }

    pills.forEach(function (p) {
        p.addEventListener('click', function (ev) {
            ev.preventDefault();
            var slug = p.getAttribute('data-category') || '';
            applyFilter(slug);
            var url = slug ? '?category=' + encodeURIComponent(slug) : window.location.pathname;
            history.pushState({ category: slug }, '', url);
            p.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        });
    });

    window.addEventListener('popstate', function () {
        var m = /[?&]category=([^&]+)/.exec(window.location.search);
        applyFilter(m ? decodeURIComponent(m[1]) : '');
    });

    var active = bar.querySelector('.cat-pill.is-active');
    applyFilter(active ? (active.getAttribute('data-category') || '') : '');
})();

// ---------- 4. Widget PPOB Dinamis + Modal Konfirmasi Transaksi ----------
(function () {
    var widget = document.getElementById('ppob-widget');
    if (!widget) return;

    var labelEl = document.getElementById('ppob-label');
    var inputEl = document.getElementById('ppob-number');
    var typeWrap = document.getElementById('ppob-type-wrap');
    var kindEl = document.getElementById('ppob-kind');
    var nomWrap = document.getElementById('ppob-nominal-wrap');
    var nomEl = document.getElementById('ppob-nominal');
    var msgEl = document.getElementById('ppob-inline-msg');
    var form = document.getElementById('ppob-form');

    var modal = document.getElementById('ppob-modal');
    var modalTitle = document.getElementById('ppob-modal-title');
    var modalBody = document.getElementById('ppob-modal-body');
    var modalFooter = document.getElementById('ppob-modal-footer');
    var confirmBtn = document.getElementById('ppob-confirm-btn');

    var currentTab = 'pln';
    var pendingTx = null;

    var configs = {
        pln: {
            serviceName: 'Listrik PLN',
            label: 'ID Pelanggan / Nomor Meter PLN',
            placeholder: 'Contoh: 53821004921',
            hasKind: true,
            kinds: [
                { v: 'token', t: 'Token Listrik Prabayar' },
                { v: 'tagihan', t: 'Tagihan Listrik Pascabayar' }
            ],
            nominals: [
                { v: 20000, p: 21500, t: 'Token Rp20.000 (Bayar Rp21.500)' },
                { v: 50000, p: 51500, t: 'Token Rp50.000 (Bayar Rp51.500)' },
                { v: 100000, p: 101500, t: 'Token Rp100.000 (Bayar Rp101.500)' },
                { v: 200000, p: 201500, t: 'Token Rp200.000 (Bayar Rp201.500)' },
                { v: 500000, p: 501500, t: 'Token Rp500.000 (Bayar Rp501.500)' }
            ]
        },
        pulsa: {
            serviceName: 'Pulsa & Paket Data',
            label: 'Nomor Handphone Tujuan',
            placeholder: 'Contoh: 081234567890',
            hasKind: true,
            kinds: [
                { v: 'pulsa', t: 'Pulsa Reguler All Operator' },
                { v: 'data', t: 'Paket Data Internet' }
            ],
            nominals: [
                { v: 15000, p: 16000, t: 'Rp15.000 / Kuota 3 GB (Rp16.000)' },
                { v: 25000, p: 26000, t: 'Rp25.000 / Kuota 6 GB (Rp26.000)' },
                { v: 50000, p: 50500, t: 'Rp50.000 / Kuota 15 GB (Rp50.500)' },
                { v: 100000, p: 99500, t: 'Rp100.000 / Kuota 35 GB (Rp99.500)' }
            ]
        },
        pdam: {
            serviceName: 'Tagihan Air PDAM',
            label: 'Nomor Pelanggan PDAM',
            placeholder: 'Contoh: 10293847',
            hasKind: false,
            nominals: null,
            billAmount: 84500,
            adminFee: 2500,
            billDesc: 'Tagihan Air PDAM Bulan Berjalan'
        },
        bpjs: {
            serviceName: 'BPJS Kesehatan',
            label: 'Nomor VA Keluarga BPJS Kesehatan',
            placeholder: 'Contoh: 8888801234567890',
            hasKind: false,
            nominals: null,
            billAmount: 152500,
            adminFee: 2500,
            billDesc: 'Iuran BPJS Kesehatan Keluarga (1 Bulan)'
        },
        internet: {
            serviceName: 'Internet & TV Kabel',
            label: 'Nomor Pelanggan Internet / TV Kabel',
            placeholder: 'Contoh: 122304958112',
            hasKind: false,
            nominals: null,
            billAmount: 317500,
            adminFee: 2500,
            billDesc: 'Tagihan Internet Fiber & TV Bulanan'
        }
    };

    function rupiah(n) {
        return 'Rp' + Number(n).toLocaleString('id-ID');
    }

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function selectTab(key) {
        if (!configs[key]) key = 'pln';
        currentTab = key;
        var cfg = configs[key];

        widget.querySelectorAll('[data-ppob-tab]').forEach(function (b) {
            b.classList.toggle('is-active', b.getAttribute('data-ppob-tab') === key);
        });

        labelEl.textContent = cfg.label;
        inputEl.placeholder = cfg.placeholder;
        if (msgEl) msgEl.hidden = true;

        if (cfg.hasKind) {
            typeWrap.hidden = false;
            kindEl.innerHTML = cfg.kinds.map(function (k) {
                return '<option value="' + k.v + '">' + k.t + '</option>';
            }).join('');
        } else {
            typeWrap.hidden = true;
        }
        updateNominalVisibility();
    }

    function updateNominalVisibility() {
        var cfg = configs[currentTab];
        var isPostpaidPln = currentTab === 'pln' && kindEl.value === 'tagihan';
        if (cfg.nominals && !isPostpaidPln) {
            nomWrap.hidden = false;
            nomEl.innerHTML = cfg.nominals.map(function (n, idx) {
                return '<option value="' + n.v + '" data-price="' + n.p + '"' + (idx === 1 ? ' selected' : '') + '>' + n.t + '</option>';
            }).join('');
        } else {
            nomWrap.hidden = true;
        }
    }

    function closeModal() {
        if (modal) modal.hidden = true;
    }

    kindEl.addEventListener('change', updateNominalVisibility);

    // Smooth scroll + aktifkan tab saat klik kartu promo samping / ikon layanan PPOB
    document.querySelectorAll('[data-open-ppob]').forEach(function (trigger) {
        trigger.addEventListener('click', function (ev) {
            ev.preventDefault();
            var key = trigger.getAttribute('data-open-ppob') || 'pln';
            selectTab(key);
            widget.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function () { inputEl.focus({ preventScroll: true }); }, 420);
        });
    });

    widget.querySelectorAll('[data-ppob-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectTab(btn.getAttribute('data-ppob-tab'));
        });
    });

    document.querySelectorAll('[data-close-ppob-modal]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var num = (inputEl.value || '').replace(/\s+/g, '');
        if (!/^[0-9+]{6,20}$/.test(num)) {
            if (msgEl) {
                msgEl.hidden = false;
                msgEl.className = 'ppob-inline-msg ppob-inline-msg--error';
                msgEl.textContent = 'Masukkan nomor pelanggan / nomor tujuan yang valid (6–20 digit angka).';
            }
            inputEl.focus();
            return;
        }
        if (msgEl) msgEl.hidden = true;

        var cfg = configs[currentTab];
        var productLabel = cfg.serviceName;
        var customerName = 'PELANGGAN SIRAKYAT #' + num.slice(-4);
        var total = 0;
        var stroom = '';

        if (currentTab === 'pln' && kindEl.value === 'token') {
            var opt = nomEl.options[nomEl.selectedIndex];
            total = +(opt.getAttribute('data-price') || opt.value);
            productLabel = 'Token Listrik PLN ' + rupiah(opt.value) + ' (Daya R1/1300 VA)';
            stroom = [1, 2, 3, 4, 5].map(function (_, i) {
                return String(((parseInt(num.slice(-4), 10) || 4821) * (i + 3) + 1357) % 10000).padStart(4, '2');
            }).join('-');
        } else if (currentTab === 'pln') {
            total = 148500;
            productLabel = 'Tagihan Listrik PLN Pascabayar (Termasuk Admin Rp2.500)';
        } else if (currentTab === 'pulsa') {
            var optP = nomEl.options[nomEl.selectedIndex];
            total = +(optP.getAttribute('data-price') || optP.value);
            productLabel = (kindEl.value === 'data' ? 'Paket Data: ' : 'Pulsa Reguler: ') + optP.text;
            customerName = 'Prabayar Seluler Indonesia';
        } else {
            total = cfg.billAmount;
            productLabel = cfg.billDesc + ' (Termasuk Admin ' + rupiah(cfg.adminFee) + ')';
        }

        pendingTx = {
            ref: 'PPOB-' + Date.now().toString().slice(-8),
            service: cfg.serviceName,
            number: num,
            customer: customerName,
            item: productLabel,
            total: total,
            stroom: stroom
        };

        if (!modal) return;
        modalTitle.textContent = 'Konfirmasi ' + cfg.serviceName;
        modalFooter.hidden = false;
        modalBody.innerHTML =
            '<div class="ppob-summary">' +
                '<div class="ppob-summary__row"><span>Layanan</span><b>' + esc(pendingTx.service) + '</b></div>' +
                '<div class="ppob-summary__row"><span>No. Pelanggan / Tujuan</span><b>' + esc(pendingTx.number) + '</b></div>' +
                '<div class="ppob-summary__row"><span>Nama / Info</span><b>' + esc(pendingTx.customer) + '</b></div>' +
                '<div class="ppob-summary__row"><span>Produk</span><b>' + esc(pendingTx.item) + '</b></div>' +
                '<div class="ppob-summary__total"><span>Total Tagihan</span><b>' + rupiah(pendingTx.total) + '</b></div>' +
            '</div>';
        modal.hidden = false;
    });

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            if (!pendingTx) return;
            modalTitle.textContent = 'Pembayaran Berhasil';
            modalFooter.hidden = true;
            var tokenHtml = pendingTx.stroom
                ? '<div class="ppob-token">Kode Stroom / Token PLN:<br><b>' + esc(pendingTx.stroom) + '</b></div>'
                : '';
            modalBody.innerHTML =
                '<div class="ppob-success-banner">' +
                    '<b>Transaksi Sukses Diproses!</b><br>Kode Referensi: <b>' + esc(pendingTx.ref) + '</b>' +
                '</div>' +
                '<div class="ppob-summary">' +
                    '<div class="ppob-summary__row"><span>Layanan</span><b>' + esc(pendingTx.service) + '</b></div>' +
                    '<div class="ppob-summary__row"><span>Nomor Tujuan</span><b>' + esc(pendingTx.number) + '</b></div>' +
                    '<div class="ppob-summary__total"><span>Total Dibayar</span><b>' + rupiah(pendingTx.total) + '</b></div>' +
                '</div>' +
                tokenHtml +
                '<div style="margin-top:16px;text-align:right">' +
                    '<button type="button" class="btn btn--primary" id="ppob-done-btn">Selesai</button>' +
                '</div>';

            var doneBtn = document.getElementById('ppob-done-btn');
            if (doneBtn) doneBtn.addEventListener('click', closeModal);

            if (msgEl) {
                msgEl.hidden = false;
                msgEl.className = 'ppob-inline-msg ppob-inline-msg--success';
                msgEl.textContent = 'Transaksi ' + pendingTx.ref + ' (' + pendingTx.service + ' - ' + pendingTx.number + ') berhasil disimulasikan.';
            }
        });
    }

    selectTab('pln');
})();

// ---------- 5. Tombol Kuantitas +/- (Halaman Detail Produk) ----------
(function () {
    document.querySelectorAll('.qty-box').forEach(function (box) {
        var input = box.querySelector('input');
        box.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var min = +input.min || 1, max = +input.max || 9999;
                var v = (+input.value || 1) + (btn.dataset.step === '+' ? 1 : -1);
                input.value = Math.min(max, Math.max(min, v));
            });
        });
    });
})();
