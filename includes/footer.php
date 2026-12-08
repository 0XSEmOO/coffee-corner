</main> <!-- نهاية المحتوى الرئيسي -->

<!-- ============ الفوتر ============ -->
<footer class="site-footer pt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4"> <!-- العمود 1: نبذة -->
                <a class="d-flex align-items-center gap-2 text-white text-decoration-none mb-3" href="<?= e(url('index.php')) ?>">
                    <span class="brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
                    <b class="fs-5"><?= e(SITE_NAME) ?></b>
                </a>
                <p class="text-white-50 small">Kami menyangrai biji kopi dengan teliti dan menyajikannya sepenuh hati. Tempat favoritmu untuk bertemu teman, bekerja, dan bersantai.</p>
                <div class="d-flex gap-2"> <!-- أيقونات التواصل الاجتماعي (روابط شكلية) -->
                    <a href="#" class="social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2"> <!-- العمود 2: روابط سريعة -->
                <h6 class="text-white mb-3">Tautan Cepat</h6>
                <ul class="list-unstyled small footer-links">
                    <li><a href="<?= e(url('menu.php')) ?>">Menu</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3"> <!-- العمود 3: الحساب -->
                <h6 class="text-white mb-3">Akun</h6>
                <ul class="list-unstyled small footer-links">
                    <li><a href="<?= e(url('login.php')) ?>">Masuk</a></li>
                    <li><a href="<?= e(url('register.php')) ?>">Daftar</a></li>
                    <li><a href="<?= e(url('cart.php')) ?>">Keranjang</a></li>
                    <li><a href="<?= e(url('admin/login.php')) ?>">Login Admin</a></li>
                </ul>
            </div>
            <div class="col-lg-3"> <!-- العمود 4: معلومات التواصل -->
                <h6 class="text-white mb-3">Hubungi Kami</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= e(CONTACT_ADDRESS) ?></li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i><?= e(CONTACT_PHONE) ?></li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i><?= e(CONTACT_EMAIL) ?></li>
                    <li><i class="bi bi-clock me-2"></i><?= e(OPEN_HOURS) ?></li>
                </ul>
            </div>
        </div>
        <div class="border-top border-secondary-subtle py-3 text-center small text-white-50">
            © <?= date('Y') ?> <?= e(SITE_NAME) ?> — Proyek Tugas Akhir Pemrograman Web
        </div>
    </div>
</footer>

<!-- حاوية إشعارات Toast (تظهر عند إضافة منتج للسلة) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastWrap"></div>
<button class="btn btn-primary rounded-circle to-top" id="toTop" type="button" aria-label="Ke atas" hidden><i class="bi bi-arrow-up"></i></button> <!-- زر العودة للأعلى -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> <!-- جافاسكريبت Bootstrap -->
<script src="<?= e(url('assets/js/main.js')) ?>"></script> <!-- جافاسكريبت الموقع -->
</body>
</html>
