/* =====================================================
   جافاسكريبت واجهة الزبائن
   كل قسم مفصول بتعليق ليسهل تعديله
   ===================================================== */
(function () {
    'use strict'; // وضع صارم لتقليل الأخطاء

    // ---------- أدوات صغيرة ----------
    const $ = (s, r = document) => r.querySelector(s);                 // اختيار عنصر واحد
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s)); // اختيار عدة عناصر
    const meta = (n) => (document.querySelector('meta[name="' + n + '"]') || {}).content || '';
    const BASE = meta('base-url');          // مسار الموقع (مثل /kafe)
    const CSRF = meta('csrf');              // رمز الحماية
    const CUR = meta('currency') || 'Rp';   // رمز العملة
    const money = (n) => CUR + ' ' + Math.round(n).toLocaleString('id-ID'); // 25000 => Rp 25.000

    // ---------- إشعار Toast من Bootstrap ----------
    function toast(msg, type) {
        const wrap = $('#toastWrap');
        if (!wrap || !window.bootstrap) return;
        const el = document.createElement('div');
        el.className = 'toast align-items-center border-0 text-bg-' + (type === 'error' ? 'danger' : 'success');
        el.setAttribute('role', 'alert');
        el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
        el.querySelector('.toast-body').textContent = msg;   // textContent لمنع حقن HTML
        wrap.appendChild(el);
        const t = new bootstrap.Toast(el, { delay: 2600 });
        t.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    // ---------- طلب إلى واجهة السلة api/cart.php ----------
    async function cartApi(action, id, qty) {
        const body = new URLSearchParams({ action: action, id: id || 0, qty: qty || 1, csrf: CSRF });
        const res = await fetch(BASE + '/api/cart.php', { method: 'POST', body: body });
        const data = await res.json().catch(() => ({ ok: false, error: 'Terjadi kesalahan.' }));
        if (!data.ok) throw new Error(data.error || 'Terjadi kesalahan.');
        return data;
    }

    // تحديث الرقم الأحمر فوق أيقونة السلة
    function setBadge(count) {
        const b = $('#cartBadge');
        if (!b) return;
        b.textContent = count;
        b.hidden = !count;
    }

    // ---------- ظل الشريط العلوي وزر الصعود عند التمرير ----------
    const nav = $('#siteNav'), toTop = $('#toTop');
    window.addEventListener('scroll', function () {
        if (nav) nav.classList.toggle('scrolled', window.scrollY > 10);
        if (toTop) toTop.hidden = window.scrollY < 500;
    }, { passive: true });
    if (toTop) toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // ---------- ظهور العناصر تدريجياً عند الوصول إليها ----------
    const reveals = $$('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); } });
        }, { threshold: 0.1 });
        reveals.forEach((el) => io.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('visible'));
    }

    // ---------- أرقام الإحصائيات المتحركة ----------
    const counters = $$('[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        const co = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (!en.isIntersecting) return;
                const el = en.target, end = parseInt(el.dataset.count, 10) || 0, t0 = performance.now();
                (function tick(now) {
                    const p = Math.min((now - t0) / 1200, 1);          // مدة الحركة 1.2 ثانية
                    el.textContent = Math.round(end * p).toLocaleString('id-ID');
                    if (p < 1) requestAnimationFrame(tick);
                })(t0);
                co.unobserve(el);
            });
        });
        counters.forEach((c) => co.observe(c));
    } else {
        counters.forEach((c) => (c.textContent = c.dataset.count));
    }

    // ---------- إضافة منتج إلى السلة (أي زر فيه الصنف js-add-cart) ----------
    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.js-add-cart');
        if (!btn) return;
        e.preventDefault();
        const qtyInput = btn.dataset.qtyInput ? $(btn.dataset.qtyInput) : null; // حقل الكمية (في صفحة التفاصيل)
        const qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
        btn.disabled = true;
        try {
            const d = await cartApi('add', btn.dataset.id, qty);
            setBadge(d.count);
            toast(d.message);
        } catch (err) {
            toast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    // ---------- أزرار الكمية + و − ----------
    $$('[data-qty]').forEach(function (box) {
        const input = $('input', box);
        let timer;
        box.addEventListener('click', function (e) {
            const b = e.target.closest('button[data-step]');
            if (!b) return;
            input.value = Math.min(50, Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(b.dataset.step, 10)));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        // في صفحة السلة (data-id): نحدّث الكمية في الخادم بعد توقف المستخدم لحظة
        if (box.dataset.id) input.addEventListener('change', function () {
            clearTimeout(timer);
            timer = setTimeout(async function () {
                try {
                    const d = await cartApi('set', box.dataset.id, parseInt(input.value, 10) || 1);
                    setBadge(d.count);
                    const sub = $('#cartSubtotal'); if (sub) sub.textContent = d.subtotal;
                    Object.keys(d.lines).forEach(function (id) {
                        const el = $('[data-line="' + id + '"]'); if (el) el.textContent = d.lines[id].total;
                    });
                } catch (err) { toast(err.message, 'error'); }
            }, 350);
        });
    });

    // ---------- حذف منتج من السلة بدون إعادة تحميل ----------
    $$('.js-remove').forEach(function (btn) {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            try {
                const d = await cartApi('remove', btn.dataset.id);
                setBadge(d.count);
                const row = btn.closest('.cart-row'); if (row) row.remove();
                if (!d.count) { location.reload(); return; }          // السلة صارت فارغة
                const sub = $('#cartSubtotal'); if (sub) sub.textContent = d.subtotal;
                toast(d.message);
            } catch (err) { toast(err.message, 'error'); }
        });
    });

    // ---------- تأكيد قبل الحذف (أي زر فيه data-confirm) ----------
    document.addEventListener('click', function (e) {
        const c = e.target.closest('[data-confirm]');
        if (c && !window.confirm(c.dataset.confirm)) e.preventDefault();
    });

    // ---------- تصفية القائمة بالقسم والبحث ----------
    const grid = $('#productGrid');
    if (grid) {
        const items = $$('.product-item', grid), pills = $$('#catPills [data-cat]'), search = $('#menuSearch'), none = $('#noResults');
        let activeCat = (($('#catPills .active') || {}).dataset || {}).cat || '0'; // القسم المختار
        function filter() {
            const q = (search && search.value || '').trim().toLowerCase();
            let shown = 0;
            items.forEach(function (c) {
                const ok = (activeCat === '0' || c.dataset.cat === activeCat) && (!q || c.dataset.name.indexOf(q) !== -1);
                c.classList.toggle('hide', !ok);
                if (ok) { shown++; const card = $('.reveal', c); if (card) card.classList.add('visible'); }
            });
            if (none) none.hidden = shown !== 0;
        }
        pills.forEach(function (p) {
            p.addEventListener('click', function () {
                pills.forEach((x) => x.classList.remove('active'));
                p.classList.add('active');
                activeCat = p.dataset.cat;
                filter();
            });
        });
        if (search) search.addEventListener('input', filter);
        filter();
    }

    // ---------- صفحة الدفع: إظهار العنوان وتحديث رسوم التوصيل ----------
    const feeEl = $('#feeValue');
    if (feeEl) {
        const addrRow = $('#addressRow'), total = $('#grandTotal');
        const fee = parseFloat(feeEl.dataset.fee), free = parseFloat(feeEl.dataset.free), sub = parseFloat(feeEl.dataset.sub);
        $$('input[name="order_type"]').forEach(function (r) {
            r.addEventListener('change', function () {
                if (!r.checked) return;
                const delivery = r.value === 'delivery';
                if (addrRow) addrRow.hidden = !delivery;                // العنوان للتوصيل فقط
                const f = delivery && sub < free ? fee : 0;              // مجاني إذا تجاوز الحد
                feeEl.textContent = money(f);
                total.textContent = money(sub + f);
            });
        });
    }
})();
