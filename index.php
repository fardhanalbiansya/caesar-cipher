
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

function filenamePart($value) {
    $part = preg_replace('/[^A-Za-z0-9]+/', ' ', trim((string) $value));
    $part = rtrim(substr(trim(preg_replace('/\s+/', ' ', $part)), 0, 32));

    return $part !== '' ? $part : 'teks';
}

$downloadName = $hasResult
    ? filenamePart($oldText) . '_' . filenamePart($result) . '.txt'
    : '';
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

                <div class="hero-art" role="img" aria-label="Ilustrasi gembok dan rangkaian elektronik">
                    <span class="art-label art-label-top">LETTER SHIFT</span>
                    <div class="hero-image-wrap"><img class="mask-image" src="assets/caesar-chiper.png" alt=""></div>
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
                                <a class="result-download" href="hasil.txt" download="<?= e($downloadName) ?>">Unduh <?= e($downloadName) ?></a>
                            </div>
                        <?php endif; ?>

                        <form action="cipher-proses.php" method="post" class="cipher-form">
                            <div class="cipher-field">
                                <label class="field-label" for="teks">Teks</label>
                                <textarea class="text-area" id="teks" name="teks" placeholder="Masukkan pesan yang ingin diproses..." required><?= e($oldText) ?></textarea>
                                <p class="field-hint">Contoh: HELLO dengan kunci 3 menjadi KHOOR.</p>
                            </div>

                            <div class="cipher-fields">
                                <div class="cipher-field">
                                    <label class="field-label" for="kunci">Kunci <span>1–25</span></label>
                                    <input class="cipher-control" type="number" id="kunci" name="kunci" min="1" max="25" step="1" placeholder="Contoh: 3" value="<?= e($oldKey) ?>" required>
                                </div>

                                <div class="cipher-field">
                                    <label class="field-label" for="aksi">Aksi</label>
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
