
<?php
session_start();

$error = $_SESSION['error'] ?? '';
$result = $_SESSION['result'] ?? '';
$downloadName = $_SESSION['download_name'] ?? '';
$oldText = $_SESSION['old_text'] ?? '';
$oldKey = $_SESSION['old_key'] ?? '';
$oldAction = $_SESSION['old_action'] ?? 'enkripsi';
$hasResult = isset($_SESSION['has_result']) && $_SESSION['has_result'] === true;

unset(
    $_SESSION['error'],
    $_SESSION['result'],
    $_SESSION['download_name'],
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
    <title>Caesar Cipher</title>
    <script>
        try {
            const savedTheme = localStorage.getItem('adhan-code-theme');
            const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme = savedTheme || (prefersDark ? 'dark' : 'light');
        } catch (error) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body id="beranda">
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="#beranda" aria-label="AdhanLab, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span>Adhan<span class="brand-light">Lab</span></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#alat">Alat</a>
                <button class="nav-panel-trigger" type="button" data-open-tutorial aria-haspopup="dialog" aria-controls="tutorial-panel">Cara kerja</button>
                <a href="#tentang">Tentang</a>
            </nav>

            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Aktifkan mode gelap" aria-pressed="false">
                <svg class="theme-icon" data-theme-icon="moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M20.2 15.3A8.8 8.8 0 0 1 8.7 3.8 8.9 8.9 0 1 0 20.2 15.3Z" fill="currentColor"/>
                </svg>
                <svg class="theme-icon" data-theme-icon="sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 2.5v2m0 15v2m9.5-9.5h-2m-15 0h-2m16.2-6.7-1.4 1.4M6.7 17.3l-1.4 1.4m13.4 0-1.4-1.4M6.7 6.7 5.3 5.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="theme-toggle-label" data-theme-label>Mode gelap</span>
            </button>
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
                <p>Spasi, angka, dan tanda baca tidak ikut bergeser.</p>
                <div class="capability-list">
                    <span class="capability">
                        <span class="capability-icon" aria-hidden="true">
                            <svg viewBox="0 0 28 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <text x="14" y="10" fill="currentColor" font-family="Arial, Helvetica, sans-serif" font-size="11" font-weight="700" text-anchor="middle" dominant-baseline="middle">A–Z</text>
                            </svg>
                        </span>
                        <span>Huruf A–Z bergeser sesuai kunci</span>
                    </span>
                    <span class="capability">
                        <span class="capability-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 8h15m-4-4 4 4-4 4M20 16H5m4-4-4 4 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>Enkripsi atau dekripsi</span>
                    </span>
                    <span class="capability">
                        <span class="capability-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 4v11m-4-4 4 4 4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>Unduh hasil sebagai file .txt</span>
                    </span>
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
                            <button class="tool-icon" id="message-tools-toggle" type="button" aria-label="Buka fitur pesan" aria-expanded="false" aria-controls="message-tools-menu">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 7.5h14M5 12h14M5 16.5h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>

                        <h3>Pesan Anda</h3>
                        <p class="card-description">Huruf besar dan kecil tetap dipertahankan. Spasi, angka, serta tanda baca tidak berubah.</p>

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
                                    <label class="field-label" id="aksi-label" for="aksi">Aksi</label>
                                    <div class="action-picker" data-action-picker>
                                        <select class="cipher-control action-picker-native" name="aksi" id="aksi" aria-labelledby="aksi-label" required>
                                            <option value="enkripsi" <?= $oldAction === 'enkripsi' ? 'selected' : '' ?>>Enkripsi</option>
                                            <option value="dekripsi" <?= $oldAction === 'dekripsi' ? 'selected' : '' ?>>Dekripsi</option>
                                        </select>
                                        <button class="cipher-control action-picker-trigger" id="aksi-trigger" type="button" role="combobox" aria-labelledby="aksi-label aksi-current" aria-haspopup="listbox" aria-controls="aksi-options" aria-expanded="false" aria-required="true" hidden>
                                            <span id="aksi-current"></span>
                                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                        <div class="action-picker-menu" id="aksi-options" role="listbox" aria-labelledby="aksi-label" hidden>
                                            <div class="action-picker-option" id="aksi-option-enkripsi" role="option" data-value="enkripsi" aria-selected="<?= $oldAction === 'enkripsi' ? 'true' : 'false' ?>">
                                                <span><strong>Enkripsi</strong><small>Geser huruf ke depan</small></span>
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3.5 8.5 3 3 6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </div>
                                            <div class="action-picker-option" id="aksi-option-dekripsi" role="option" data-value="dekripsi" aria-selected="<?= $oldAction === 'dekripsi' ? 'true' : 'false' ?>">
                                                <span><strong>Dekripsi</strong><small>Kembalikan huruf semula</small></span>
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3.5 8.5 3 3 6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button class="button button-dark button-submit" type="submit">Proses pesan</button>

                            <div id="cipher-feedback" aria-live="polite">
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
                            </div>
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
            <div class="footer-inner">
                <div class="footer-top">
                    <div class="footer-identity">
                        <a class="brand footer-brand" href="#beranda">
                            <span class="brand-mark" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                            </span>
                            <span>Adhan<span class="brand-light">Lab</span></span>
                        </a>
                        <p>Belajar kriptografi klasik lewat pergeseran huruf.</p>
                    </div>
                    <nav class="footer-nav" aria-label="Navigasi footer">
                        <a href="#alat">Mulai proses</a>
                        <button type="button" data-open-tutorial aria-haspopup="dialog" aria-controls="tutorial-panel">Cara kerja</button>
                        <a href="#beranda">Kembali ke beranda</a>
                    </nav>
                </div>

                <div class="footer-columns">
                    <section class="footer-column" aria-labelledby="footer-tools-title">
                        <h2 id="footer-tools-title">Mulai</h2>
                        <a href="#teks">Tulis pesan</a>
                        <a href="#kunci">Atur kunci pergeseran</a>
                        <a href="#aksi">Pilih enkripsi atau dekripsi</a>
                    </section>
                    <section class="footer-column" aria-labelledby="footer-guide-title">
                        <h2 id="footer-guide-title">Panduan</h2>
                        <button type="button" data-open-tutorial aria-haspopup="dialog" aria-controls="tutorial-panel">Langkah penggunaan</button>
                        <a href="#alat">Contoh kunci 3: HELLO → KHOOR</a>
                        <a href="#cipher-feedback">Lihat area hasil</a>
                    </section>
                    <section class="footer-column" aria-labelledby="footer-cipher-title">
                        <h2 id="footer-cipher-title">Tentang Caesar Cipher</h2>
                        <p>Metode ini menggeser setiap huruf A–Z sesuai angka kunci. Spasi, angka, dan tanda baca tetap seperti semula.</p>
                    </section>
                    <section class="footer-column" aria-labelledby="footer-note-title">
                        <h2 id="footer-note-title">Catatan</h2>
                        <p>Caesar Cipher cocok untuk belajar konsep sandi klasik, tetapi tidak untuk melindungi informasi rahasia.</p>
                    </section>
                </div>

                <div class="footer-community">
                    <div class="footer-social-icons">
                        <a href="https://www.youtube.com/channel/UCKm5lZj29Onp6o4C2piGk5Q" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true" fill-rule="evenodd"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.5v-7l6.3 3.5-6.3 3.5Z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/in/fardhanalbiansya/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Fardhan Albiansya">
                            <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true" fill-rule="evenodd"><path d="M20.4 2H3.6C2.7 2 2 2.7 2 3.6v16.8c0 .9.7 1.6 1.6 1.6h16.8c.9 0 1.6-.7 1.6-1.6V3.6c0-.9-.7-1.6-1.6-1.6ZM8 18.5H5V9.4h3v9.1ZM6.5 8.2a1.7 1.7 0 1 1 0-3.4 1.7 1.7 0 0 1 0 3.4Zm12.5 10.3h-3v-4.4c0-1.1 0-2.4-1.5-2.4s-1.7 1.1-1.7 2.3v4.5h-3V9.4h2.9v1.2h.1c.4-.8 1.4-1.5 2.8-1.5 3 0 3.5 2 3.5 4.6v4.8Z"/></svg>
                        </a>
                        <a href="https://github.com/fardhanalbiansya" target="_blank" rel="noopener noreferrer" aria-label="GitHub fardhanalbiansya">
                            <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.39-1.305.705-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/parrdhannn/" target="_blank" rel="noopener noreferrer" aria-label="Instagram parrdhannn">
                            <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true" fill-rule="evenodd"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2.2A2.8 2.8 0 0 0 4.2 7v10A2.8 2.8 0 0 0 7 19.8h10a2.8 2.8 0 0 0 2.8-2.8V7A2.8 2.8 0 0 0 17 4.2H7Zm5 3.1a4.7 4.7 0 1 1 0 9.4 4.7 4.7 0 0 1 0-9.4Zm0 2.2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm5.1-3.3a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2Z"/></svg>
                        </a>
                        <a href="https://www.threads.com/@parrdhannn" target="_blank" rel="noopener noreferrer" aria-label="Threads parrdhannn">
                            <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098c1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015c-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164c1.43 1.783 3.631 2.698 6.54 2.717c2.623-.02 4.358-.631 5.8-2.045c1.647-1.613 1.618-3.593 1.09-4.798c-.31-.71-.873-1.3-1.634-1.75c-.192 1.352-.622 2.446-1.284 3.272c-.886 1.102-2.14 1.704-3.73 1.79c-1.202.065-2.361-.218-3.259-.801c-1.063-.689-1.685-1.74-1.752-2.964c-.065-1.19.408-2.285 1.33-3.082c.88-.76 2.119-1.207 3.583-1.291a14 14 0 0 1 3.02.142c-.126-.742-.375-1.332-.75-1.757c-.513-.586-1.308-.883-2.359-.89h-.029c-.844 0-1.992.232-2.721 1.32l-1.757-1.18c.98-1.454 2.568-2.256 4.478-2.256h.044c3.194.02 5.097 1.975 5.287 5.388q.163.07.321.142c1.49.7 2.58 1.761 3.154 3.07c.797 1.82.871 4.79-1.548 7.158c-1.85 1.81-4.094 2.628-7.277 2.65Zm1.003-11.69q-.362 0-.739.021c-1.836.103-2.98.946-2.916 2.143c.067 1.256 1.452 1.839 2.784 1.767c1.224-.065 2.818-.543 3.086-3.71a10.5 10.5 0 0 0-2.215-.221"/></svg>
                        </a>
                    </div>
                    <a class="footer-about" href="#footer-cipher-title">ABOUT</a>
                </div>

                <div class="footer-bottom">
                    <p>© 2026 AdhanLab · Caesar Cipher</p>
                    <span>Dibuat untuk belajar kriptografi klasik</span>
                    <a href="#beranda" class="back-top">Kembali ke atas</a>
                </div>
            </div>
        </footer>
    </div>
    <script src="assets/vendor/animation/core.min.js"></script>
    <script src="assets/vendor/animation/scroll.min.js"></script>
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const themeToggleLabel = themeToggle.querySelector('[data-theme-label]');
        const applyTheme = (theme) => {
            const isDark = theme === 'dark';
            const nextModeLabel = isDark ? 'terang' : 'gelap';
            document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.setAttribute('aria-label', `Beralih ke mode ${nextModeLabel}`);
            themeToggleLabel.textContent = `Mode ${nextModeLabel}`;
        };

        applyTheme(document.documentElement.dataset.theme || 'light');
        let themeTransitionFrame = 0;
        let themeTransitionTimeout = 0;

        themeToggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            if (themeTransitionFrame) cancelAnimationFrame(themeTransitionFrame);
            if (themeTransitionTimeout) clearTimeout(themeTransitionTimeout);

            document.documentElement.classList.add('theme-transitioning');
            void document.body.offsetHeight;
            themeTransitionFrame = requestAnimationFrame(() => {
                themeTransitionFrame = requestAnimationFrame(() => {
                    themeTransitionFrame = 0;
                    applyTheme(nextTheme);
                    try {
                        localStorage.setItem('adhan-code-theme', nextTheme);
                    } catch (error) {
                        // Keep the selected theme for this page view if storage is unavailable.
                    }

                    themeTransitionTimeout = window.setTimeout(() => {
                        document.documentElement.classList.remove('theme-transitioning');
                        themeTransitionTimeout = 0;
                    }, 2000);
                });
            });
        });

        const tutorialPanel = document.getElementById('tutorial-panel');
        const cipherForm = document.querySelector('.cipher-form');
        const cipherFeedback = document.getElementById('cipher-feedback');
        let scrollAnimationFrame = 0;
        let scrollController;

        const cancelSmoothScroll = () => {
            if (scrollAnimationFrame) cancelAnimationFrame(scrollAnimationFrame);
            scrollAnimationFrame = 0;
            scrollController?.abort();
            scrollController = undefined;
            document.documentElement.classList.remove('custom-scroll-active');
        };

        const scrollToTarget = (target, { hash = '', updateHash = false, focusTarget = false } = {}) => {
            if (!target) return;

            cancelSmoothScroll();

            if (updateHash && hash && window.location.hash !== hash) {
                window.history.pushState(null, '', hash);
            }

            const scrollMargin = parseFloat(window.getComputedStyle(target).scrollMarginTop) || 0;
            const startY = window.scrollY;
            const targetY = Math.max(0, target.getBoundingClientRect().top + startY - scrollMargin);

            const finishScroll = () => {
                scrollAnimationFrame = 0;
                scrollController?.abort();
                scrollController = undefined;
                document.documentElement.classList.remove('custom-scroll-active');
                if (focusTarget) target.focus({ preventScroll: true });
            };

            if (Math.abs(targetY - startY) < 2) {
                document.documentElement.classList.add('custom-scroll-active');
                window.scrollTo(0, targetY);
                finishScroll();
                return;
            }

            const distance = targetY - startY;
            const duration = Math.min(1200, Math.max(750, Math.abs(distance) * 0.65));
            const startedAt = performance.now();
            document.documentElement.classList.add('custom-scroll-active');
            scrollController = new AbortController();
            const stopOnUserScroll = (event) => {
                if (event.type === 'keydown' && !['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', 'Home', 'End', ' '].includes(event.key)) return;
                cancelSmoothScroll();
            };
            window.addEventListener('wheel', stopOnUserScroll, { passive: true, signal: scrollController.signal });
            window.addEventListener('touchstart', stopOnUserScroll, { passive: true, signal: scrollController.signal });
            window.addEventListener('pointerdown', stopOnUserScroll, { passive: true, signal: scrollController.signal });
            window.addEventListener('keydown', stopOnUserScroll, { signal: scrollController.signal });

            const animate = (now) => {
                const progress = Math.min((now - startedAt) / duration, 1);
                const eased = progress < 0.5
                    ? 4 * progress * progress * progress
                    : 1 - Math.pow(-2 * progress + 2, 3) / 2;

                window.scrollTo(0, startY + distance * eased);

                if (progress < 1) {
                    scrollAnimationFrame = requestAnimationFrame(animate);
                } else {
                    finishScroll();
                }
            };

            scrollAnimationFrame = requestAnimationFrame(animate);
        };

        document.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                if (!link.hash || link.hash === '#') return;
                const target = document.getElementById(decodeURIComponent(link.hash.slice(1)));
                if (!target) return;
                event.preventDefault();
                scrollToTarget(target, {
                    hash: link.hash,
                    updateHash: true,
                    focusTarget: target.matches('textarea, input, select')
                });
            });
        });

        if (cipherForm && cipherFeedback) {
            const submitButton = cipherForm.querySelector('.button-submit');
            const submitLabel = submitButton.textContent;

            const scrollToCipherCard = () => {
                const card = cipherForm.closest('.caesar-card');
                const target = card?.querySelector('.card-description') || card || cipherForm;
                scrollToTarget(target);
            };

            if (cipherFeedback.querySelector('.status-success')) {
                requestAnimationFrame(scrollToCipherCard);
            }

            const showCipherError = (message) => {
                const error = document.createElement('div');
                error.className = 'cipher-feedback status-error';
                error.setAttribute('role', 'alert');
                error.textContent = message;
                cipherFeedback.replaceChildren(error);
                animateCipherFeedback(error);
            };

            const animateCipherFeedback = (feedback, { focusCard = false } = {}) => {
                feedback.animate(
                    [
                        { opacity: 0, transform: 'translateY(12px)' },
                        { opacity: 1, transform: 'translateY(0)' }
                    ],
                    { duration: 420, easing: 'cubic-bezier(.22, 1, .36, 1)' }
                );

                if (focusCard) {
                    scrollToCipherCard();
                    return;
                }

                const bounds = cipherFeedback.getBoundingClientRect();
                if (bounds.top < 0 || bounds.bottom > window.innerHeight) {
                    scrollToTarget(cipherFeedback);
                }
            };

            cipherForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                submitButton.disabled = true;
                submitButton.textContent = 'Memproses...';

                try {
                    const response = await fetch(cipherForm.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: new FormData(cipherForm)
                    });
                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        showCipherError(data.error || 'Pesan tidak dapat diproses. Silakan coba lagi.');
                    } else {
                        const success = document.createElement('div');
                        success.className = 'cipher-feedback status-success';
                        success.setAttribute('role', 'status');

                        const heading = document.createElement('strong');
                        heading.textContent = 'Proses berhasil.';

                        const result = document.createElement('span');
                        result.className = 'cipher-result';
                        result.textContent = data.result;

                        const download = document.createElement('a');
                        download.className = 'result-download';
                        download.href = `hasil.txt?v=${Date.now()}`;
                        download.download = data.download_name;
                        download.textContent = `Unduh ${data.download_name}`;

                        success.append(heading, result, download);
                        cipherFeedback.replaceChildren(success);
                        animateCipherFeedback(success, { focusCard: true });
                    }
                } catch (error) {
                    showCipherError('Terjadi kendala saat memproses pesan. Silakan coba lagi.');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = submitLabel;
                }
            });
        }

        document.querySelectorAll('[data-open-tutorial]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                if (!tutorialPanel.open) {
                    tutorialPanel.classList.remove('is-closing');
                    document.body.classList.add('tutorial-open');
                    tutorialPanel.showModal();
                }
            });
        });

        const closeTutorial = () => {
            if (tutorialPanel.open && !tutorialPanel.classList.contains('is-closing')) {
                tutorialPanel.classList.add('is-closing');
            }
        };

        document.querySelector('[data-close-tutorial]').addEventListener('click', closeTutorial);
        tutorialPanel.addEventListener('cancel', (event) => {
            event.preventDefault();
            closeTutorial();
        });
        tutorialPanel.addEventListener('animationend', (event) => {
            if (event.target === tutorialPanel && event.animationName === 'tutorial-panel-exit') {
                tutorialPanel.classList.remove('is-closing');
                tutorialPanel.close();
            }
        });
        tutorialPanel.addEventListener('close', () => {
            tutorialPanel.classList.remove('is-closing');
            document.body.classList.remove('tutorial-open');
        });
        tutorialPanel.addEventListener('click', (event) => {
            const panelBounds = tutorialPanel.getBoundingClientRect();
            const clickedOutsidePanel = event.clientX < panelBounds.left
                || event.clientX > panelBounds.right
                || event.clientY < panelBounds.top
                || event.clientY > panelBounds.bottom;

            if (clickedOutsidePanel) closeTutorial();
        });

        const scrollRevealGroups = [
            document.querySelectorAll('.hero-copy > *'),
            document.querySelectorAll('.hero-art'),
            document.querySelectorAll('.capabilities > p, .capabilities .capability'),
            document.querySelectorAll('.tools-section .section-heading > *'),
            document.querySelectorAll('.tool-card > *'),
            document.querySelectorAll('.footer-top > *'),
            document.querySelectorAll('.footer-column > *'),
            document.querySelectorAll('.footer-community > *'),
            document.querySelectorAll('.footer-bottom > *')
        ];

        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -48px 0px'
            });

            document.documentElement.classList.add('has-scroll-reveal');
            scrollRevealGroups.forEach((group) => {
                group.forEach((target, index) => {
                    target.style.setProperty('--reveal-delay', `${Math.min(index, 3) * 110}ms`);
                    target.dataset.scrollReveal = '';
                    revealObserver.observe(target);
                });
            });
        }

        const clickableSelector = 'a, button, [role="button"]';
        const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

        const wordHeadings = [];

        document.querySelectorAll('.hero h1, .section-heading h2').forEach((heading) => {
            const label = heading.textContent.trim();
            const fragment = document.createDocumentFragment();
            const words = [];

            heading.setAttribute('aria-label', label);

            label.split(/(\s+)/).forEach((word) => {
                if (/^\s+$/.test(word)) {
                    fragment.append(document.createTextNode(word));
                    return;
                }

                const mask = document.createElement('span');
                const animatedWord = document.createElement('span');
                mask.className = 'word-mask';
                mask.setAttribute('aria-hidden', 'true');
                animatedWord.className = 'word';
                animatedWord.textContent = word;
                mask.append(animatedWord);
                fragment.append(mask);
                words.push(animatedWord);
            });

            heading.replaceChildren(fragment);
            wordHeadings.push({ heading, words });
        });

        if (window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);

            wordHeadings.forEach(({ heading, words }) => {
                gsap.fromTo(words, {
                    autoAlpha: 0,
                    yPercent: 115
                }, {
                    autoAlpha: 1,
                    yPercent: 0,
                    duration: reducedMotionQuery.matches ? 0.18 : 0.75,
                    stagger: reducedMotionQuery.matches ? 0.07 : 0.12,
                    ease: reducedMotionQuery.matches ? 'none' : 'power3.out',
                    scrollTrigger: {
                        trigger: heading,
                        start: 'top 84%',
                        once: true
                    }
                });
            });

            if (document.readyState === 'complete') {
                ScrollTrigger.refresh();
            } else {
                window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
            }
        } else if ('IntersectionObserver' in window) {
            const wordRevealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.querySelectorAll('.word').forEach((word, index) => {
                        word.style.setProperty('--word-delay', `${index * 75}ms`);
                    });
                    entry.target.classList.add('is-word-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

            wordHeadings.forEach(({ heading }) => {
                heading.classList.add('has-word-reveal');
                wordRevealObserver.observe(heading);
            });
        }

        const keyField = document.getElementById('kunci');
        keyField?.addEventListener('wheel', () => keyField.blur(), { passive: true });

        document.addEventListener('click', (event) => {
            const source = event.target instanceof Element ? event.target : null;
            const control = source?.closest(clickableSelector);

            if (!control || control.matches(':disabled') || reducedMotionQuery.matches) return;

            control.animate(
                [
                    { transform: 'scale(1)' },
                    { transform: 'scale(.96)', offset: 0.4 },
                    { transform: 'scale(1)' }
                ],
                {
                    duration: 280,
                    easing: 'cubic-bezier(.22, 1, .36, 1)'
                }
            );
        });
    </script>
    <script src="assets/js/action-picker.js?v=<?= filemtime(__DIR__ . '/assets/js/action-picker.js') ?>"></script>
    <script src="assets/js/fitur-pesan.js?v=<?= filemtime(__DIR__ . '/assets/js/fitur-pesan.js') ?>"></script>
</body>
</html>
