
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
    <title>Caesar Cipher | IPB University</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="card">

        <!-- BAGIAN KIRI -->
        <section class="art-panel">

            <div class="brand">
                <div class="brand-mark">IPB</div>

                <div>
                    <div class="brand-name">IPB University</div>
                    <div class="brand-sub">INSTITUT PERTANIAN BOGOR</div>
                </div>
            </div>

            <span class="dot one"></span>
            <span class="dot two"></span>
            <span class="dot three"></span>

            <!-- IKON KODE -->
            <div class="decor code" aria-hidden="true">
                &lt;/&gt;
            </div>

            <!-- ILUSTRASI TOPENG HACKER -->
            <div class="mask-wrap" role="img" aria-label="Ilustrasi topeng hacker">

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

            <div class="art-footer">
                © 2026 Institut Pertanian Bogor<br>
                Praktikum Keamanan Perangkat Lunak
            </div>

        </section>


        <!-- BAGIAN KANAN -->
        <section class="form-panel">

            <div class="form-content">

                <h1>Caesar Cipher</h1>

                <p class="subtitle">
                    Enkripsi dan dekripsi pesan dengan metode kriptografi klasik.
                </p>

                <!-- PESAN ERROR -->
                <?php if ($error !== ''): ?>

                    <div class="message error">
                        <?= e($error) ?>
                    </div>

                <?php endif; ?>


                <!-- HASIL PROSES -->
                <?php if ($hasResult): ?>

                    <div class="message success">

                        Proses berhasil. Hasil:

                        <span class="result-text">
                            <?= e($result) ?>
                        </span>

                        <a class="result-download"
                           href="hasil.txt"
                           download>
                            Unduh hasil.txt
                        </a>

                    </div>

                <?php endif; ?>


                <!-- FORM CAESAR CIPHER -->
                <form action="cipher-proses.php" method="post">

                    <div class="field">

                        <label for="teks">Teks</label>

                        <textarea
                            id="teks"
                            name="teks"
                            placeholder="Masukkan pesan yang ingin diproses..."
                            required><?= e($oldText) ?></textarea>

                    </div>


                    <div class="field-row">

                        <div class="field">

                            <label for="kunci">Kunci (1–25)</label>

                            <input
                                type="number"
                                id="kunci"
                                name="kunci"
                                min="1"
                                max="25"
                                step="1"
                                placeholder="Contoh: 3"
                                value="<?= e($oldKey) ?>"
                                required>

                        </div>


                        <div class="field">

                            <label for="aksi">Aksi</label>

                            <select name="aksi" id="aksi" required>

                                <option
                                    value="enkripsi"
                                    <?= $oldAction === 'enkripsi' ? 'selected' : '' ?>>
                                    Enkripsi
                                </option>

                                <option
                                    value="dekripsi"
                                    <?= $oldAction === 'dekripsi' ? 'selected' : '' ?>>
                                    Dekripsi
                                </option>

                            </select>

                        </div>

                    </div>


                    <p class="hint">
                        Huruf besar dan kecil dipertahankan.
                        Spasi, angka, dan tanda baca tidak berubah.
                    </p>


                    <button class="submit-btn" type="submit">
                        Proses Sekarang &nbsp; →
                    </button>

                </form>


                <div class="bottom-links">

                    <div>
                        Contoh:
                        <strong>HELLO</strong>
                        + kunci
                        <strong>3</strong>
                        =
                        <strong>KHOOR</strong>
                    </div>

                    <div class="small">
                        IPB University · Institut Pertanian Bogor
                    </div>

                </div>

            </div>

        </section>

    </main>

</body>
</html>
