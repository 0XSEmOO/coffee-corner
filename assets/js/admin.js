/* =====================================================
   جافاسكريبت لوحة التحكم
   ===================================================== */
(function () {
    'use strict';

    // تأكيد قبل الحذف: أي زر فيه data-confirm
    document.addEventListener('click', function (e) {
        var c = e.target.closest('[data-confirm]');
        if (c && !window.confirm(c.dataset.confirm)) e.preventDefault();
    });

    // إرسال النموذج تلقائياً عند تغيير القائمة (مثل تغيير حالة الطلب)
    document.querySelectorAll('[data-autosubmit]').forEach(function (s) {
        s.addEventListener('change', function () { s.form.submit(); });
    });

    // بحث فوري داخل الجدول: حقل فيه data-table-filter="#اسم_الجدول"
    document.querySelectorAll('[data-table-filter]').forEach(function (input) {
        var rows = document.querySelectorAll(input.dataset.tableFilter + ' tbody tr');
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            rows.forEach(function (r) { r.hidden = q && r.textContent.toLowerCase().indexOf(q) === -1; });
        });
    });
})();
