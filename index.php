
<?php
session_start();

$error = $_SESSION['error'] ?? '';
$result = $_SESSION['result'] ?? '';
$oldText = $_SESSION['old_text'] ?? '';
$oldKey = $_SESSION['old_key'] ?? '';
$oldAction = $_SESSION['old_action'] ?? 'enkripsi';
$hasResult = isset($_SESSION['has_result']) && $_SESSION['has_result'] === true;

unset(
    $_SESSION['error'],
    $_SESSION['result'],
    $_SESSION['old_text'],
    $_SESSION['old_key'],
    $_SESSION['old_action'],
    $_SESSION['has_result']
);

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caesar Cipher | AdhanCode</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="beranda">
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="index.php" aria-label="AdhanCode, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span>Adhan<span class="brand-light">Code</span></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#alat">Alat</a>
                <button class="nav-panel-trigger" type="button" data-open-tutorial aria-haspopup="dialog" aria-controls="tutorial-panel">Cara kerja</button>
                <a href="#tentang">Tentang</a>
            </nav>

            <a class="header-link" href="#alat">Mulai sekarang</a>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> KRIPTOGRAFI KLASIK</p>
                    <h1 id="hero-title">Enkripsi pesan dengan Caesar Cipher.</h1>
                    <p class="hero-description">Geser huruf untuk menyamarkan pesan, lalu kembalikan ke teks semula dengan kunci yang sama.</p>
                    <div class="hero-actions">
                        <a class="button button-dark" href="#alat">Mulai proses</a>
                        <button class="button button-quiet" type="button" data-open-tutorial aria-haspopup="dialog" aria-controls="tutorial-panel">Pelajari caranya</button>
                    </div>
                    <p class="hero-caption"><span class="caption-mark" aria-hidden="true">✓</span> Teks diproses langsung melalui formulir ini.</p>
                </div>

                <div class="hero-art" role="img" aria-label="Ilustrasi topeng bertema keamanan pesan">
                    <span class="art-label art-label-top">LETTER SHIFT</span>
                    <div class="mask-art">
                        <svg viewBox="0 0 440 500"
                     xmlns="http://www.w3.org/2000/svg">

                    <defs>
                        <linearGradient id="face" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#ffffff"/>
                            <stop offset=".55" stop-color="#e9f0ed"/>
                            <stop offset="1" stop-color="#b9c9c4"/>
                        </linearGradient>

                        <linearGradient id="edge" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#263d39"/>
                            <stop offset="1" stop-color="#071f1c"/>
                        </linearGradient>
                    </defs>

                    <!-- BENTUK TOPENG -->
                    <path
                        d="M220 20 C130 20 61 49 49 111 C39 168 64 281 90 352 C112 415 164 462 220 486 C276 462 328 415 350 352 C376 281 401 168 391 111 C379 49 310 20 220 20Z"
                        fill="url(#edge)"
                        stroke="#061d19"
                        stroke-width="10"/>

                    <path
                        d="M220 34 C138 34 75 61 65 116 C56 168 80 278 104 344 C125 402 174 445 220 466 C266 445 315 402 336 344 C360 278 384 168 375 116 C365 61 302 34 220 34Z"
                        fill="url(#face)"
                        stroke="#8da39b"
                        stroke-width="4"/>

                    <!-- ALIS -->
                    <path
                        d="M88 168 C127 125 174 130 208 166"
                        fill="none"
                        stroke="#142824"
                        stroke-width="16"
                        stroke-linecap="round"/>

                    <path
                        d="M352 168 C313 125 266 130 232 166"
                        fill="none"
                        stroke="#142824"
                        stroke-width="16"
                        stroke-linecap="round"/>

                    <!-- MATA -->
                    <path
                        d="M86 211 C121 178 169 179 207 210 C175 241 122 246 86 211Z"
                        fill="#071b18"/>

                    <path
                        d="M354 211 C319 178 271 179 233 210 C265 241 318 246 354 211Z"
                        fill="#071b18"/>

                    <path
                        d="M99 209 C132 195 169 197 195 211"
                        fill="none"
                        stroke="#718780"
                        stroke-width="5"
                        stroke-linecap="round"/>

                    <path
                        d="M341 209 C308 195 271 197 245 211"
                        fill="none"
                        stroke="#718780"
                        stroke-width="5"
                        stroke-linecap="round"/>

                    <!-- HIDUNG -->
                    <path
                        d="M220 207 C211 250 197 283 190 302 C199 316 210 319 220 316 C230 319 241 316 250 302 C243 283 229 250 220 207Z"
                        fill="#dce6e2"
                        stroke="#82958e"
                        stroke-width="4"
                        stroke-linejoin="round"/>

                    <path
                        d="M190 302 C199 312 209 315 220 310 C231 315 241 312 250 302"
                        fill="none"
                        stroke="#253c36"
                        stroke-width="7"
                        stroke-linecap="round"/>

                    <!-- KUMIS -->
                    <path
                        d="M213 332 C178 337 154 319 130 307 C137 348 166 372 205 355 C214 351 218 343 220 337 C222 343 226 351 235 355 C274 372 303 348 310 307 C286 319 262 337 227 332 C224 331 222 328 220 326 C218 328 216 331 213 332Z"
                        fill="#102622"/>

                    <path
                        d="M130 307 C158 323 181 331 207 326"
                        fill="none"
                        stroke="#6f837b"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <path
                        d="M310 307 C282 323 259 331 233 326"
                        fill="none"
                        stroke="#6f837b"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <!-- MULUT DAN JANGGUT -->
                    <path
                        d="M165 377 C195 391 245 391 275 377 C263 416 242 439 220 451 C198 439 177 416 165 377Z"
                        fill="#102622"/>

                    <path
                        d="M183 383 C204 390 236 390 257 383"
                        fill="none"
                        stroke="#f5faf7"
                        stroke-width="6"
                        stroke-linecap="round"/>

                    <path
                        d="M220 397 L220 441"
                        stroke="#d4e0da"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <!-- DETAIL PIPI -->
                    <path
                        d="M91 270 C112 290 132 297 151 299"
                        fill="none"
                        stroke="#9cafa8"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <path
                        d="M349 270 C328 290 308 297 289 299"
                        fill="none"
                        stroke="#9cafa8"
                        stroke-width="4"
                        stroke-linecap="round"/>

                    <path
                        d="M111 112 C142 77 181 68 220 68 C259 68 298 77 329 112"
                        fill="none"
                        stroke="#ffffff"
                        stroke-opacity=".8"
                        stroke-width="5"
                        stroke-linecap="round"/>

                </svg>
                    </div>
                    <span class="art-label art-label-bottom">CAESAR CIPHER</span>
                </div>
            </section>

            <section class="capabilities" aria-label="Fitur Caesar Cipher">
                <p>Proses pesan dengan langkah yang sederhana.</p>
                <div class="capability-list">
                    <span class="capability"><span class="capability-icon" aria-hidden="true">A–Z</span> Pergeseran huruf</span>
                    <span class="capability"><span class="capability-icon" aria-hidden="true">↔</span> Enkripsi &amp; dekripsi</span>
                    <span class="capability capability-text"><span class="capability-icon" aria-hidden="true">↓</span> Unduh hasil</span>
                </div>
            </section>

            <section class="tools-section" aria-labelledby="tools-title">
                <div class="section-heading" id="alat">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-dot"></span> RUANG KERJA</p>
                        <h2 id="tools-title">Atur pesan yang ingin diproses.</h2>
                    </div>
                    <p class="section-intro">Masukkan teks, tentukan kunci pergeseran, lalu pilih enkripsi atau dekripsi.</p>
                </div>

                <div class="tool-grid caesar-grid">
                    <article class="tool-card caesar-card">
                        <div class="tool-card-top">
                            <span class="tool-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 7.5h14M5 12h9M5 16.5h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                    <path d="m16 10 3 2-3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="step-number">01 / CAESAR CIPHER</span>
                        </div>

                        <h3>Pesan Anda</h3>
                        <p class="card-description">Huruf besar dan kecil tetap dipertahankan. Spasi, angka, serta tanda baca tidak berubah.</p>

                        <?php if ($error !== ''): ?>
                            <div class="cipher-feedback status-error" role="alert">
                                <?= e($error) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($hasResult): ?>
                            <div class="cipher-feedback status-success" role="status">
                                <strong>Proses berhasil.</strong>
                                <span class="cipher-result"><?= e($result) ?></span>
                                <a class="result-download" href="hasil.txt" download>Unduh hasil.txt <span aria-hidden="true">↓</span></a>
                            </div>
                        <?php endif; ?>

                        <form action="cipher-proses.php" method="post" class="cipher-form">
                            <div class="cipher-field">
                                <label class="field-label" for="teks">Teks <span>INPUT</span></label>
                                <textarea class="text-area" id="teks" name="teks" placeholder="Masukkan pesan yang ingin diproses..." required><?= e($oldText) ?></textarea>
                                <p class="field-hint">Contoh: HELLO dengan kunci 3 menjadi KHOOR.</p>
                            </div>

                            <div class="cipher-fields">
                                <div class="cipher-field">
                                    <label class="field-label" for="kunci">Kunci <span>1–25</span></label>
                                    <input class="cipher-control" type="number" id="kunci" name="kunci" min="1" max="25" step="1" placeholder="Contoh: 3" value="<?= e($oldKey) ?>" required>
                                </div>

                                <div class="cipher-field">
                                    <label class="field-label" for="aksi">Aksi <span>MODE</span></label>
                                    <select class="cipher-control" name="aksi" id="aksi" required>
                                        <option value="enkripsi" <?= $oldAction === 'enkripsi' ? 'selected' : '' ?>>Enkripsi</option>
                                        <option value="dekripsi" <?= $oldAction === 'dekripsi' ? 'selected' : '' ?>>Dekripsi</option>
                                    </select>
                                </div>
                            </div>

                            <button class="button button-dark button-submit" type="submit">Proses pesan</button>
                        </form>
                    </article>
                </div>
            </section>

        </main>

        <dialog class="tutorial-panel" id="tutorial-panel" aria-labelledby="how-title">
            <div class="tutorial-panel-inner">
                <div class="tutorial-panel-top">
                    <button class="tutorial-close" type="button" data-close-tutorial aria-label="Tutup panduan">&times;</button>
                </div>
                <div class="how-heading">
                    <h2 id="how-title">Tiga langkah untuk mengolah pesan.</h2>
                </div>
                <p class="tutorial-intro">Gunakan formulir Caesar Cipher untuk menyamarkan pesan atau mengembalikannya ke teks semula.</p>
                <div class="how-grid">
                    <div class="how-step"><span>01</span><h3>Masukkan teks</h3><p>Tulis atau tempel pesan pada kolom Teks. Huruf besar, spasi, angka, dan tanda baca tetap dipertahankan.</p></div>
                    <div class="how-step"><span>02</span><h3>Pilih kunci dan aksi</h3><p>Masukkan kunci pergeseran 1–25, lalu pilih Enkripsi untuk menggeser huruf maju atau Dekripsi untuk menggesernya kembali.</p></div>
                    <div class="how-step"><span>03</span><h3>Proses dan unduh</h3><p>Tekan Proses pesan untuk melihat hasilnya. Setelah berhasil, unduh hasil dalam format TXT.</p></div>
                </div>
            </div>
        </dialog>

        <footer class="site-footer" id="tentang">
            <a class="brand footer-brand" href="#beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span>Adhan<span class="brand-light">Code</span></span>
            </a>
            <p>© 2026 AdhanCode · Caesar Cipher</p>
            <a href="#beranda" class="back-top">Kembali ke atas</a>
        </footer>
    </div>
    <script>
        const tutorialPanel = document.getElementById('tutorial-panel');

        document.querySelectorAll('[data-open-tutorial]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                if (!tutorialPanel.open) {
                    document.body.classList.add('tutorial-open');
                    tutorialPanel.showModal();
                }
            });
        });

        document.querySelector('[data-close-tutorial]').addEventListener('click', () => tutorialPanel.close());
        tutorialPanel.addEventListener('close', () => document.body.classList.remove('tutorial-open'));
        tutorialPanel.addEventListener('click', (event) => {
            const panelBounds = tutorialPanel.getBoundingClientRect();
            const clickedOutsidePanel = event.clientX < panelBounds.left
                || event.clientX > panelBounds.right
                || event.clientY < panelBounds.top
                || event.clientY > panelBounds.bottom;

            if (clickedOutsidePanel) tutorialPanel.close();
        });
    </script>
</body>
</html>
