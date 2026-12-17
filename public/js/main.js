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

// ---------- 3. Filter Kategori Beranda Instan (Ikon Ruparupa & Pill) ----------
(function () {
    var bar = document.getElementById('cat-bar');
    if (!bar) return;
    var pills = bar.querySelectorAll('[data-category]');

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

    var active = bar.querySelector('[data-category].is-active');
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

// ---------- 6. Interaktivitas Halaman Checkout (Pilih Alamat Shopee, Kurir, Kanal Pembayaran & Voucher AJAX) ----------
(function () {
    var form = document.getElementById('checkout-form');
    if (!form) return;

    var subtotal = parseFloat(form.getAttribute('data-subtotal') || '0') || 0;
    var promoUrl = form.getAttribute('data-promo-url') || '';
    var saveAddrUrl = form.getAttribute('data-save-addr-url') || '';
    var csrfToken = form.getAttribute('data-csrf') || '';
    var shippingCost = 0;
    var shippingOrig = 10000;
    var discountAmount = 0;

    var shipText = document.getElementById('co-shipping-text');
    var discRow = document.getElementById('co-discount-row');
    var discText = document.getElementById('co-discount-text');
    var totalEl = document.getElementById('co-grand-total');
    var mobTotalEl = document.getElementById('co-mob-total');
    var mobSaveEl = document.getElementById('co-mob-save');
    var mobSubmitBtn = document.getElementById('co-mob-submit-btn');

    var promoInput = document.getElementById('promo_code');
    var applyBtn = document.getElementById('apply-voucher-btn');
    var voucherMsg = document.getElementById('voucher-msg');
    var voucherBadgeTop = document.getElementById('co-voucher-badge-top');

    var payCatInput = document.getElementById('co-pay-category');
    var payPreview = document.getElementById('pay-transfer-preview');
    var payCodNote = document.getElementById('pay-cod-note');
    var payLogo = document.getElementById('co-pay-logo');
    var payBadge = document.getElementById('co-pay-badge');
    var payName = document.getElementById('co-pay-name');
    var payNum = document.getElementById('co-pay-number');
    var payHolder = document.getElementById('co-pay-holder');
    var copyBtn = document.getElementById('co-copy-number');
    var submitBtn = document.getElementById('co-submit-btn');

    function rupiah(n) {
        return 'Rp' + Math.max(0, Math.round(n)).toLocaleString('id-ID');
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function recalc() {
        var grand = Math.max(0, subtotal - discountAmount + shippingCost);
        var savedShip = Math.max(0, shippingOrig - shippingCost);
        var totalSaved = savedShip + discountAmount;

        if (shipText) {
            shipText.textContent = shippingCost > 0 ? rupiah(shippingCost) : 'Gratis';
            shipText.classList.toggle('text-green', shippingCost === 0);
        }
        if (discRow && discText) {
            discRow.hidden = discountAmount <= 0;
            discText.textContent = '-' + rupiah(discountAmount);
        }
        if (totalEl) totalEl.textContent = rupiah(grand);
        if (mobTotalEl) mobTotalEl.textContent = rupiah(grand);
        if (mobSaveEl) {
            mobSaveEl.hidden = totalSaved <= 0;
            mobSaveEl.textContent = 'Hemat ' + rupiah(totalSaved);
        }
    }

    function syncPayment(radio) {
        if (!radio) return;
        var cat = radio.getAttribute('data-category') || 'bank_transfer';
        var isCod = cat === 'cod';
        if (payCatInput) payCatInput.value = cat;
        if (payPreview) payPreview.hidden = isCod;
        if (payCodNote) payCodNote.hidden = !isCod;
        if (!isCod) {
            if (payLogo) {
                payLogo.src = radio.getAttribute('data-logo') || '';
                payLogo.alt = radio.getAttribute('data-name') || '';
            }
            if (payBadge) payBadge.textContent = radio.getAttribute('data-badge') || '';
            if (payName) payName.textContent = radio.getAttribute('data-name') || '';
            if (payNum) payNum.textContent = radio.getAttribute('data-number') || '';
            if (payHolder) payHolder.textContent = radio.getAttribute('data-holder') || 'SIRakyat Marketplace';
            if (copyBtn) copyBtn.setAttribute('data-copy', radio.getAttribute('data-number') || '');
        }
        if (submitBtn) {
            submitBtn.textContent = isCod ? 'Buat Pesanan COD Sekarang' : 'Buat Pesanan & Lanjut Bayar';
        }
        if (mobSubmitBtn) {
            mobSubmitBtn.textContent = isCod ? 'Buat Pesanan COD' : 'Buat Pesanan';
        }
    }

    form.querySelectorAll('input[name="courier"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            shippingCost = parseFloat(radio.getAttribute('data-cost') || '0') || 0;
            shippingOrig = parseFloat(radio.getAttribute('data-orig') || '0') || 0;
            recalc();
        });
    });

    form.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            syncPayment(radio);
        });
    });

    var checkedPay = form.querySelector('input[name="payment_method"]:checked');
    if (checkedPay) syncPayment(checkedPay);

    function checkVoucher(code) {
        if (!promoUrl) return;
        var fd = new FormData();
        fd.append('code', code);
        fetch(promoUrl, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (voucherMsg) {
                    voucherMsg.hidden = false;
                    voucherMsg.className = 'voucher-msg ' + (data.ok ? 'voucher-msg--ok' : 'voucher-msg--err');
                    voucherMsg.textContent = data.message || '';
                }
                discountAmount = data.ok ? (parseFloat(data.discount) || 0) : 0;
                if (voucherBadgeTop) {
                    voucherBadgeTop.textContent = data.ok ? ('-' + rupiah(discountAmount)) : 'Pilih / Ketik Kode';
                }
                recalc();
            })
            .catch(function () {
                if (voucherMsg) {
                    voucherMsg.hidden = false;
                    voucherMsg.className = 'voucher-msg voucher-msg--err';
                    voucherMsg.textContent = 'Gagal memeriksa kode voucher.';
                }
            });
    }

    if (applyBtn && promoInput) {
        applyBtn.addEventListener('click', function () {
            checkVoucher(promoInput.value.trim());
        });
    }

    form.querySelectorAll('[data-pick-voucher]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            var code = chip.getAttribute('data-pick-voucher') || '';
            if (promoInput) promoInput.value = code;
            checkVoucher(code);
        });
    });

    // ---- Drawer "Pilih Alamat" Gaya Shopee ----
    var openAddrCard = document.getElementById('co-open-addr-btn');
    var addrSheet = document.getElementById('addr-sheet');
    var addrTitle = document.getElementById('addr-sheet-title');
    var addrBack = document.getElementById('addr-sheet-back');
    var listView = document.getElementById('addr-list-view');
    var formView = document.getElementById('addr-form-view');
    var listContainer = document.getElementById('addr-list-container');
    var openAddBtn = document.getElementById('addr-open-add');
    var afId = document.getElementById('af-id');
    var afName = document.getElementById('af-name');
    var afPhone = document.getElementById('af-phone');
    var afLabel = document.getElementById('af-label');
    var afAddress = document.getElementById('af-address');
    var afDefault = document.getElementById('af-default');
    var afMsg = document.getElementById('af-msg');
    var afCancel = document.getElementById('af-cancel');
    var afSave = document.getElementById('af-save');

    var hName = document.getElementById('co-h-name');
    var hPhone = document.getElementById('co-h-phone');
    var hAddr = document.getElementById('co-h-address');
    var dLabel = document.getElementById('co-addr-label');
    var dName = document.getElementById('co-addr-name');
    var dPhone = document.getElementById('co-addr-phone');
    var dText = document.getElementById('co-addr-text');

    function applySelectedAddress(ad) {
        if (hName) hName.value = ad.recipient_name || '';
        if (hPhone) hPhone.value = ad.phone || '';
        if (hAddr) hAddr.value = ad.address || '';
        if (dLabel) dLabel.textContent = ad.is_default ? 'Utama' : (ad.label || 'Alamat');
        if (dName) dName.textContent = ad.recipient_name || 'Pembeli';
        if (dPhone) dPhone.textContent = ad.phone ? '(' + ad.phone + ')' : '';
        if (dText) {
            dText.textContent = ad.address || '';
            dText.classList.remove('is-empty');
        }
    }

    function showListView() {
        if (listView) listView.hidden = false;
        if (formView) formView.hidden = true;
        if (addrTitle) addrTitle.textContent = 'Pilih Alamat';
        if (afMsg) afMsg.hidden = true;
    }

    function setLabelChip(lbl) {
        if (afLabel) afLabel.value = lbl || 'Utama';
        document.querySelectorAll('[data-set-label]').forEach(function (c) {
            c.classList.toggle('is-active', c.getAttribute('data-set-label') === (lbl || 'Utama'));
        });
    }

    function showFormView(mode, data) {
        if (listView) listView.hidden = true;
        if (formView) formView.hidden = false;
        if (addrTitle) addrTitle.textContent = mode === 'edit' ? 'Ubah Alamat' : 'Tambah Alamat Baru';
        if (afMsg) afMsg.hidden = true;
        if (afId) afId.value = data && data.id ? data.id : '0';
        if (afName) afName.value = (data && data.recipient_name) || (hName ? hName.value : '');
        if (afPhone) afPhone.value = (data && data.phone) || (hPhone ? hPhone.value : '');
        if (afAddress) afAddress.value = (data && data.address) || '';
        if (afDefault) afDefault.checked = data ? !!data.is_default : true;
        setLabelChip((data && data.label) || 'Utama');
    }

    function renderAddressList(addresses, selectedId) {
        if (!listContainer) return;
        if (!addresses || !addresses.length) {
            listContainer.innerHTML = '<div class="addr-empty">Belum ada alamat tersimpan.</div>';
            return;
        }
        listContainer.innerHTML = addresses.map(function (ad, idx) {
            var sel = selectedId ? (String(ad.id) === String(selectedId)) : (idx === 0);
            var pill = Number(ad.is_default) ? '<span class="addr-default-pill">Utama</span>' : '<span class="addr-label-pill">' + esc(ad.label || 'Rumah') + '</span>';
            var ph = ad.phone ? '<span>| ' + esc(ad.phone) + '</span>' : '';
            return '<div class="addr-item ' + (sel ? 'is-selected' : '') + '"' +
                ' data-addr-id="' + esc(ad.id) + '"' +
                ' data-addr-label="' + esc(ad.label) + '"' +
                ' data-addr-name="' + esc(ad.recipient_name) + '"' +
                ' data-addr-phone="' + esc(ad.phone) + '"' +
                ' data-addr-text="' + esc(ad.address) + '"' +
                ' data-addr-default="' + esc(ad.is_default) + '">' +
                '<button type="button" class="addr-item__pick" data-pick-addr>' +
                    '<span class="addr-radio"></span>' +
                    '<div class="addr-item__info">' +
                        '<div class="addr-item__top"><b>' + esc(ad.recipient_name) + '</b>' + ph + '</div>' +
                        '<p>' + esc(ad.address) + '</p>' + pill +
                    '</div>' +
                '</button>' +
                '<button type="button" class="addr-item__edit" data-edit-addr>Ubah</button>' +
            '</div>';
        }).join('');
    }

    if (openAddrCard && addrSheet) {
        var openSheet = function () {
            showListView();
            addrSheet.hidden = false;
        };
        openAddrCard.addEventListener('click', openSheet);
        openAddrCard.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); openSheet(); }
        });
    }

    if (addrBack && addrSheet) {
        addrBack.addEventListener('click', function () {
            if (formView && !formView.hidden) {
                showListView();
            } else {
                addrSheet.hidden = true;
            }
        });
    }
    document.querySelectorAll('[data-close-addr]').forEach(function (el) {
        el.addEventListener('click', function () { if (addrSheet) addrSheet.hidden = true; });
    });

    if (openAddBtn) {
        openAddBtn.addEventListener('click', function () {
            showFormView('add', { id: 0, recipient_name: hName ? hName.value : '', phone: hPhone ? hPhone.value : '', address: '', label: 'Rumah', is_default: 1 });
        });
    }
    if (afCancel) afCancel.addEventListener('click', showListView);

    document.querySelectorAll('[data-set-label]').forEach(function (c) {
        c.addEventListener('click', function () { setLabelChip(c.getAttribute('data-set-label')); });
    });

    if (listContainer) {
        listContainer.addEventListener('click', function (ev) {
            var item = ev.target.closest('.addr-item');
            if (!item) return;
            var data = {
                id: item.getAttribute('data-addr-id'),
                label: item.getAttribute('data-addr-label'),
                recipient_name: item.getAttribute('data-addr-name'),
                phone: item.getAttribute('data-addr-phone'),
                address: item.getAttribute('data-addr-text'),
                is_default: item.getAttribute('data-addr-default') === '1'
            };
            if (ev.target.closest('[data-edit-addr]')) {
                showFormView('edit', data);
                return;
            }
            if (ev.target.closest('[data-pick-addr]')) {
                listContainer.querySelectorAll('.addr-item').forEach(function (el) { el.classList.remove('is-selected'); });
                item.classList.add('is-selected');
                applySelectedAddress(data);
                if (addrSheet) addrSheet.hidden = true;
            }
        });
    }

    if (afSave) {
        afSave.addEventListener('click', function () {
            var name = (afName.value || '').trim();
            var phone = (afPhone.value || '').trim();
            var addr = (afAddress.value || '').trim();
            if (!name || !addr) {
                if (afMsg) {
                    afMsg.hidden = false;
                    afMsg.className = 'voucher-msg voucher-msg--err';
                    afMsg.textContent = 'Nama penerima dan alamat lengkap wajib diisi.';
                }
                return;
            }
            afSave.disabled = true;
            afSave.textContent = 'Menyimpan...';
            var fd = new FormData();
            fd.append('csrf', csrfToken);
            fd.append('address_id', afId.value || '0');
            fd.append('label', afLabel.value || 'Utama');
            fd.append('recipient_name', name);
            fd.append('phone', phone);
            fd.append('address', addr);
            fd.append('is_default', afDefault && afDefault.checked ? '1' : '0');

            var reqAddrUrl = saveAddrUrl;
            if (window.location.protocol === 'https:' && reqAddrUrl.indexOf('http://') === 0) {
                reqAddrUrl = reqAddrUrl.replace(/^http:\/\//i, 'https://');
            }
            fetch(reqAddrUrl, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function (r) {
                    return r.text().then(function (txt) {
                        try { return JSON.parse(txt); }
                        catch (e) { return { ok: false, message: 'Respon server tidak valid. Muat ulang halaman lalu coba lagi.' }; }
                    });
                })
                .then(function (res) {
                    afSave.disabled = false;
                    afSave.textContent = 'Simpan & Gunakan Alamat';
                    if (!res.ok) {
                        if (afMsg) {
                            afMsg.hidden = false;
                            afMsg.className = 'voucher-msg voucher-msg--err';
                            afMsg.textContent = res.message || 'Gagal menyimpan alamat.';
                        }
                        return;
                    }
                    renderAddressList(res.addresses || [], res.saved_id);
                    var picked = (res.addresses || []).filter(function (a) { return String(a.id) === String(res.saved_id); })[0] || {
                        recipient_name: name, phone: phone, address: addr, label: afLabel.value, is_default: afDefault.checked
                    };
                    applySelectedAddress(picked);
                    showListView();
                    if (addrSheet) addrSheet.hidden = true;
                })
                .catch(function () {
                    afSave.disabled = false;
                    afSave.textContent = 'Simpan & Gunakan Alamat';
                    if (afMsg) {
                        afMsg.hidden = false;
                        afMsg.className = 'voucher-msg voucher-msg--err';
                        afMsg.textContent = 'Terjadi gangguan jaringan saat menyimpan alamat.';
                    }
                });
        });
    }

    // Pastikan alamat terisi sebelum submit; jika kosong, buka langsung drawer Pilih Alamat
    form.addEventListener('submit', function (ev) {
        if (!hAddr || !hAddr.value.trim()) {
            ev.preventDefault();
            if (addrSheet) {
                showFormView('add', { id: 0, recipient_name: hName ? hName.value : '', phone: hPhone ? hPhone.value : '', address: '', label: 'Utama', is_default: 1 });
                addrSheet.hidden = false;
            }
        }
    });

    recalc();
})();

// ---------- 7. Preview Foto Profil (Akun Saya) & Modal Scan (Bottom Bar Mobile) ----------
(function () {
    // Preview foto avatar instan saat user memilih file
    var avatarInput = document.getElementById('avatar-file');
    var avatarImg = document.getElementById('avatar-preview-img');
    var avatarInit = document.getElementById('avatar-initial');
    if (avatarInput && avatarImg) {
        avatarInput.addEventListener('change', function () {
            var file = avatarInput.files && avatarInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                avatarImg.src = ev.target.result;
                avatarImg.style.display = 'block';
                if (avatarInit) avatarInit.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    }

    // Buka/tutup Modal Scan dari Bottom Navigation Mobile
    var scanModal = document.getElementById('scan-modal');
    var openScan = document.getElementById('open-scan-modal');
    if (scanModal && openScan) {
        openScan.addEventListener('click', function () {
            scanModal.hidden = false;
        });
        scanModal.querySelectorAll('[data-close-scan]').forEach(function (el) {
            el.addEventListener('click', function () {
                scanModal.hidden = true;
            });
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && !scanModal.hidden) scanModal.hidden = true;
        });
    }
})();

// ---------- 8. Interaktivitas Halaman Wishlist (Cari, Mode Ubah, Drawer Filter & Urutkan) ----------
(function () {
    var grid = document.getElementById('rw-grid');
    if (!grid) return;

    var panel = document.getElementById('rw-panel');
    var searchInput = document.getElementById('rw-search-input');
    var searchClear = document.getElementById('rw-search-clear');
    var noMatch = document.getElementById('rw-no-match');
    var sortLabel = document.getElementById('rw-sort-label');

    var drawer = document.getElementById('rw-filter-drawer');
    var openFilterBtn = document.getElementById('rw-open-filter');
    var openSortBtn = document.getElementById('rw-open-sort');
    var resetBtn = document.getElementById('rw-filter-reset');
    var applyBtn = document.getElementById('rw-filter-apply');

    var state = { query: '', sort: 'default', stock: 'all', cats: [] };
    var sortNames = {
        default: 'Urutkan',
        popular: 'Populer',
        price_asc: 'Termurah',
        price_desc: 'Termahal'
    };

    // Toggle mode Ubah (munculkan tombol hapus x di semua kartu)
    document.querySelectorAll('[data-wish-edit-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!panel) return;
            var editing = panel.classList.toggle('is-editing');
            document.querySelectorAll('[data-wish-edit-toggle]').forEach(function (b) {
                b.textContent = editing ? 'Selesai' : 'Ubah';
            });
        });
    });

    function renderWishlist() {
        var cards = Array.prototype.slice.call(grid.querySelectorAll('.rw-card'));

        // Urutkan kartu
        cards.sort(function (a, b) {
            if (state.sort === 'price_asc') return (+a.dataset.price) - (+b.dataset.price);
            if (state.sort === 'price_desc') return (+b.dataset.price) - (+a.dataset.price);
            if (state.sort === 'popular') return (+b.dataset.sold) - (+a.dataset.sold);
            return (+a.dataset.idx) - (+b.dataset.idx);
        });
        cards.forEach(function (c) { grid.appendChild(c); });

        // Filter kartu
        var visible = 0;
        var q = state.query.toLowerCase();
        cards.forEach(function (c) {
            var matchQuery = !q || (c.dataset.name || '').indexOf(q) !== -1;
            var matchStock = state.stock === 'all' || c.dataset.stock === state.stock;
            var matchCat = !state.cats.length || state.cats.indexOf(c.dataset.cat) !== -1;
            var show = matchQuery && matchStock && matchCat;
            c.hidden = !show;
            if (show) visible++;
        });
        if (noMatch) noMatch.hidden = visible > 0;
        if (sortLabel) sortLabel.textContent = sortNames[state.sort] || 'Urutkan';
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            state.query = searchInput.value.trim();
            if (searchClear) searchClear.hidden = state.query === '';
            renderWishlist();
        });
    }
    if (searchClear && searchInput) {
        searchClear.addEventListener('click', function () {
            searchInput.value = '';
            state.query = '';
            searchClear.hidden = true;
            renderWishlist();
            searchInput.focus();
        });
    }

    function openDrawer() { if (drawer) drawer.hidden = false; }
    function closeDrawer() { if (drawer) drawer.hidden = true; }

    if (openFilterBtn) openFilterBtn.addEventListener('click', openDrawer);
    if (openSortBtn) openSortBtn.addEventListener('click', openDrawer);
    document.querySelectorAll('[data-close-rw-drawer]').forEach(function (el) {
        el.addEventListener('click', closeDrawer);
    });

    if (drawer) {
        drawer.querySelectorAll('#rw-sort-chips .rw-chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                drawer.querySelectorAll('#rw-sort-chips .rw-chip').forEach(function (c) {
                    c.classList.remove('is-active');
                });
                chip.classList.add('is-active');
                state.sort = chip.getAttribute('data-sort') || 'default';
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                state.sort = 'default';
                state.stock = 'all';
                state.cats = [];
                drawer.querySelectorAll('#rw-sort-chips .rw-chip').forEach(function (c, i) {
                    c.classList.toggle('is-active', i === 0);
                });
                var allRadio = drawer.querySelector('input[name="rw_stock"][value="all"]');
                if (allRadio) allRadio.checked = true;
                drawer.querySelectorAll('input[name="rw_cat"]').forEach(function (cb) { cb.checked = false; });
                renderWishlist();
            });
        }

        if (applyBtn) {
            applyBtn.addEventListener('click', function () {
                var checkedRadio = drawer.querySelector('input[name="rw_stock"]:checked');
                state.stock = checkedRadio ? checkedRadio.value : 'all';
                state.cats = Array.prototype.slice.call(drawer.querySelectorAll('input[name="rw_cat"]:checked'))
                    .map(function (cb) { return cb.value; });
                renderWishlist();
                closeDrawer();
            });
        }
    }
})();

// ---------- 9. Shortcut Lingkaran Pastel Tokopedia -> Filter Tab Kategori Instan ----------
(function () {
    var feed = document.getElementById('for-you-feed');
    var bar = document.getElementById('cat-bar');
    if (!feed || !bar) return;

    document.querySelectorAll('[data-shortcut-cat]').forEach(function (link) {
        link.addEventListener('click', function (ev) {
            ev.preventDefault();
            var slug = link.getAttribute('data-shortcut-cat') || '';
            var targetTab = bar.querySelector('[data-category="' + slug + '"]') || bar.querySelector('[data-category=""]');
            if (targetTab) targetTab.click();
            feed.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
})();

// ---------- 10. Interaktivitas Pusat Bantuan, Keranjang Ruparupa & Rating Reviews ----------
(function () {
    // A. Pencarian FAQ Pusat Bantuan
    var helpInput = document.getElementById('help-search-input');
    var faqList = document.getElementById('faq-list');
    var faqEmpty = document.getElementById('faq-empty');
    if (helpInput && faqList) {
        helpInput.addEventListener('input', function () {
            var q = helpInput.value.trim().toLowerCase();
            var visible = 0;
            faqList.querySelectorAll('.faq-item').forEach(function (item) {
                var txt = item.getAttribute('data-faq-text') || '';
                var show = !q || txt.indexOf(q) !== -1;
                item.hidden = !show;
                if (show) {
                    visible++;
                    if (q) item.open = true;
                }
            });
            if (faqEmpty) faqEmpty.hidden = visible > 0;
        });
    }

    // B. Keranjang Ruparupa: Checkbox Pilih Semua, Per Toko, Catatan & Voucher Drawer
    var cartRoot = document.getElementById('rc-cart-root');
    if (cartRoot) {
        var selectAll = document.getElementById('rc-select-all');
        var selCountEl = document.getElementById('rc-selected-count');
        var sumQtyEl = document.getElementById('rc-sum-qty');
        var sumOrigEl = document.getElementById('rc-sum-orig');
        var sumPromoEl = document.getElementById('rc-sum-promo');
        var sumTotalEl = document.getElementById('rc-sum-total');
        var mobTotalEl = document.getElementById('rc-mobile-total');
        var mobQtyEl = document.getElementById('rc-mobile-qty');
        var voucherBtn = document.getElementById('rc-voucher-toggle');
        var voucherDrawer = document.getElementById('rc-voucher-drawer');

        function rupiah(n) {
            return 'Rp' + Math.max(0, Math.round(n)).toLocaleString('id-ID');
        }

        function recalcCart() {
            var checkedRows = 0;
            var totalQty = 0;
            var origTotal = 0;
            var netTotal = 0;
            var allChecks = cartRoot.querySelectorAll('.rc-item-check');

            cartRoot.querySelectorAll('.rc-item').forEach(function (row) {
                var cb = row.querySelector('.rc-item-check');
                if (cb && cb.checked) {
                    var qty = parseInt(row.dataset.qty || '1', 10) || 1;
                    var price = parseFloat(row.dataset.price || '0') || 0;
                    var orig = parseFloat(row.dataset.orig || price) || price;
                    checkedRows++;
                    totalQty += qty;
                    origTotal += orig * qty;
                    netTotal += price * qty;
                }
            });

            var saved = Math.max(0, origTotal - netTotal);
            if (selCountEl) selCountEl.textContent = checkedRows;
            if (sumQtyEl) sumQtyEl.textContent = totalQty;
            if (sumOrigEl) sumOrigEl.textContent = rupiah(origTotal);
            if (sumPromoEl) sumPromoEl.textContent = '-' + rupiah(saved);
            if (sumTotalEl) sumTotalEl.textContent = rupiah(netTotal);
            if (mobTotalEl) mobTotalEl.textContent = rupiah(netTotal);
            if (mobQtyEl) mobQtyEl.textContent = totalQty;

            if (selectAll) {
                selectAll.checked = allChecks.length > 0 && checkedRows === allChecks.length;
            }
            cartRoot.querySelectorAll('.rc-store').forEach(function (st) {
                var stCb = st.querySelector('.rc-store-check');
                var items = st.querySelectorAll('.rc-item-check');
                var checked = st.querySelectorAll('.rc-item-check:checked');
                if (stCb) stCb.checked = items.length > 0 && checked.length === items.length;
            });
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                cartRoot.querySelectorAll('.rc-item-check, .rc-store-check').forEach(function (cb) {
                    cb.checked = selectAll.checked;
                });
                recalcCart();
            });
        }

        cartRoot.querySelectorAll('.rc-store-check').forEach(function (stCb) {
            stCb.addEventListener('change', function () {
                var group = stCb.closest('.rc-store');
                if (group) {
                    group.querySelectorAll('.rc-item-check').forEach(function (cb) {
                        cb.checked = stCb.checked;
                    });
                }
                recalcCart();
            });
        });

        cartRoot.querySelectorAll('.rc-item-check').forEach(function (cb) {
            cb.addEventListener('change', recalcCart);
        });

        cartRoot.querySelectorAll('[data-toggle-note]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var wrap = btn.nextElementSibling;
                if (!wrap) return;
                wrap.hidden = !wrap.hidden;
                if (!wrap.hidden) {
                    var inp = wrap.querySelector('input');
                    if (inp) inp.focus();
                }
            });
        });

        if (voucherBtn && voucherDrawer) {
            voucherBtn.addEventListener('click', function () {
                voucherDrawer.hidden = !voucherDrawer.hidden;
            });
        }

        // Input manual & tombol +/- jumlah barang di keranjang (langsung update DB & total)
        cartRoot.querySelectorAll('.rc-qty-form').forEach(function (qForm) {
            var input = qForm.querySelector('.rc-qty-input');
            var row = qForm.closest('.rc-item');
            if (!input) return;
            var initialVal = parseInt(input.value, 10) || 1;
            var maxStock = parseInt(input.max, 10) || 9999;

            function submitQty(nextVal) {
                if (nextVal < 0) nextVal = 0;
                if (nextVal > maxStock) nextVal = maxStock;
                input.value = nextVal;
                if (row) {
                    row.dataset.qty = String(Math.max(1, nextVal));
                    recalcCart();
                }
                qForm.submit();
            }

            // Pilih seluruh angka saat diklik supaya langsung mudah ketik misal "10"
            input.addEventListener('focus', function () { input.select(); });

            // Update preview total secara instan saat user mengetik angka
            input.addEventListener('input', function () {
                var v = parseInt(input.value, 10);
                if (!isNaN(v) && v >= 1 && row) {
                    row.dataset.qty = String(Math.min(maxStock, v));
                    recalcCart();
                }
            });

            // Simpan ke server saat selesai ketik (blur/change) atau tekan Enter
            input.addEventListener('change', function () {
                var v = parseInt(input.value, 10);
                if (isNaN(v) || v < 1) v = 1;
                if (v > maxStock) v = maxStock;
                if (v !== initialVal) {
                    submitQty(v);
                } else {
                    input.value = initialVal;
                }
            });

            qForm.querySelectorAll('.rc-qty-step').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var delta = parseInt(btn.getAttribute('data-delta') || '0', 10);
                    var cur = parseInt(input.value, 10) || 1;
                    var next = cur + delta;
                    if (next > maxStock) next = maxStock;
                    submitQty(next);
                });
            });
        });

        recalcCart();
    }

    // C. Rating & Reviews: Filter Pill & Lightbox Zoom Foto
    var rrFilters = document.getElementById('rr-filters');
    var rrList = document.getElementById('rr-list');
    var rrEmpty = document.getElementById('rr-empty');
    if (rrFilters && rrList) {
        rrFilters.querySelectorAll('[data-rr-filter]').forEach(function (pill) {
            pill.addEventListener('click', function () {
                rrFilters.querySelectorAll('[data-rr-filter]').forEach(function (p) {
                    p.classList.remove('is-active');
                });
                pill.classList.add('is-active');

                var mode = pill.getAttribute('data-rr-filter') || 'all';
                var cards = Array.prototype.slice.call(rrList.querySelectorAll('.rr-card'));

                cards.sort(function (a, b) {
                    if (mode === 'highest') return (+b.dataset.rating) - (+a.dataset.rating);
                    if (mode === 'lowest') return (+a.dataset.rating) - (+b.dataset.rating);
                    if (mode === 'newest') return (+a.dataset.days) - (+b.dataset.days);
                    return (+a.dataset.idx) - (+b.dataset.idx);
                });
                cards.forEach(function (c) { rrList.appendChild(c); });

                var visible = 0;
                cards.forEach(function (c) {
                    var show = true;
                    if (mode === 'verified') show = c.dataset.verified === '1';
                    if (mode === 'photos') show = c.dataset.photos === '1';
                    c.hidden = !show;
                    if (show) visible++;
                });
                if (rrEmpty) rrEmpty.hidden = visible > 0;
            });
        });
    }

    var lightbox = document.getElementById('rr-lightbox');
    var lbImg = document.getElementById('rr-lightbox-img');
    if (lightbox && lbImg) {
        document.querySelectorAll('[data-zoom-photo]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                lbImg.src = btn.getAttribute('data-zoom-photo') || '';
                lightbox.hidden = false;
            });
        });
        lightbox.querySelectorAll('[data-close-lightbox]').forEach(function (el) {
            el.addEventListener('click', function () {
                lightbox.hidden = true;
            });
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && !lightbox.hidden) lightbox.hidden = true;
        });
    }
})();

// ---------- 11. Halaman Pembayaran & Riwayat (Salin Nomor/Nominal, Countdown 24 Jam, Preview Bukti & Modal) ----------
(function () {
    // A. Tombol Salin Nomor Rekening / E-Wallet / Nominal (mendukung HTTP LAN & HTTPS)
    function copyText(text, btn) {
        if (!text) return;
        function done() {
            var orig = btn.getAttribute('data-orig-label') || btn.textContent;
            btn.setAttribute('data-orig-label', orig);
            btn.textContent = 'Tersalin ✓';
            btn.classList.add('is-copied');
            setTimeout(function () {
                btn.textContent = orig;
                btn.classList.remove('is-copied');
            }, 1800);
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done).catch(function () {
                fallbackCopy(text, done);
            });
        } else {
            fallbackCopy(text, done);
        }
    }

    function fallbackCopy(text, cb) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        cb();
    }

    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            copyText(btn.getAttribute('data-copy') || '', btn);
        });
    });

    // B. Hitung Mundur Batas Waktu Pembayaran (24 Jam)
    var cdEl = document.getElementById('pay-countdown');
    if (cdEl) {
        var deadlineMs = Date.parse(cdEl.getAttribute('data-deadline') || '');
        if (!isNaN(deadlineMs)) {
            var pad = function (n) { return String(Math.max(0, n)).padStart(2, '0'); };
            var tickCd = function () {
                var diff = Math.floor((deadlineMs - Date.now()) / 1000);
                if (diff <= 0) {
                    cdEl.textContent = '00 : 00 : 00';
                    return;
                }
                var h = Math.floor(diff / 3600);
                var m = Math.floor((diff % 3600) / 60);
                var s = diff % 60;
                cdEl.textContent = pad(h) + ' : ' + pad(m) + ' : ' + pad(s);
            };
            tickCd();
            setInterval(tickCd, 1000);
        }
    }

    // C. Preview Instan Foto Bukti Pembayaran (/pembeli/pembayaran)
    var proofFile = document.getElementById('pay_proof_file');
    var proofImg = document.getElementById('pay-proof-preview');
    if (proofFile && proofImg) {
        proofFile.addEventListener('change', function () {
            var file = proofFile.files && proofFile.files[0];
            if (!file) { proofImg.hidden = true; return; }
            var reader = new FileReader();
            reader.onload = function (ev) {
                proofImg.src = ev.target.result;
                proofImg.hidden = false;
            };
            reader.readAsDataURL(file);
        });
    }

    // D. Modal Preview Bukti Pembayaran di Riwayat Pesanan Pembeli
    var buyerModal = document.getElementById('buyer-proof-modal');
    var buyerImg = document.getElementById('buyer-proof-img');
    var buyerTitle = document.getElementById('buyer-proof-title');
    if (buyerModal && buyerImg) {
        document.querySelectorAll('[data-buyer-proof]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                buyerImg.src = btn.getAttribute('data-buyer-proof') || '';
                if (buyerTitle) buyerTitle.textContent = 'Bukti Pembayaran ' + (btn.getAttribute('data-buyer-code') || '');
                buyerModal.hidden = false;
            });
        });
        buyerModal.querySelectorAll('[data-close-buyer-proof]').forEach(function (el) {
            el.addEventListener('click', function () { buyerModal.hidden = true; });
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && !buyerModal.hidden) buyerModal.hidden = true;
        });
    }
})();
