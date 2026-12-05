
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

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --green-dark: #073d32;
            --green-deep: #052f28;
            --green: #168b70;
            --mint: #5cc5a8;
            --mint-light: #b8e8dc;
            --white: #f8fffc;
            --text: #f5fffb;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);

            background:
                radial-gradient(circle at 12% 15%, rgba(111, 211, 181, .18) 0 45px, transparent 46px),
                radial-gradient(circle at 88% 82%, rgba(111, 211, 181, .17) 0 85px, transparent 86px),
                radial-gradient(circle at 72% 8%, rgba(111, 211, 181, .10) 0 130px, transparent 131px),
                linear-gradient(135deg, #0d5546, #052f29 65%, #073d32);

            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border: 1px solid rgba(151, 229, 207, .13);
            border-radius: 50%;
            pointer-events: none;
        }

        body::before {
            width: 430px;
            height: 430px;
            left: -230px;
            bottom: -250px;
        }

        body::after {
            width: 320px;
            height: 320px;
            right: -170px;
            top: -170px;
        }

        .card {
            width: min(1220px, 100%);
            min-height: 670px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            position: relative;
            isolation: isolate;
            border: 1px solid rgba(174, 238, 220, .25);
            border-radius: 28px;
            overflow: hidden;
            background: rgba(4, 48, 40, .76);
            box-shadow: 0 28px 80px rgba(0, 0, 0, .27);
        }

        /* BAGIAN KIRI */

        .art-panel {
            position: relative;
            min-height: 670px;
            padding: 42px 44px 30px;
            color: #0b5142;
            background: var(--white);
            border-radius: 28px 42% 42% 28px / 28px 50% 50% 28px;
            overflow: hidden;
        }

        .art-panel::before {
            content: "";
            position: absolute;
            width: 510px;
            height: 510px;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -48%);
            border-radius: 50%;

            background:
                radial-gradient(circle, rgba(7, 75, 60, .13) 0 39%, transparent 40%),
                radial-gradient(circle, rgba(104, 194, 169, .32) 0 63%, transparent 64%);
        }

        /* LOGO IPB */

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 13px;
            color: #123b79;
        }

        .brand-mark {
            width: 60px;
            height: 60px;
            display: grid;
            place-items: center;
            border: 2px solid #17458b;
            border-radius: 50%;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -2px;
        }

        .brand-name {
            font-size: 23px;
            line-height: 1.05;
            font-weight: 700;
        }

        .brand-sub {
            margin-top: 5px;
            font-size: 12px;
            letter-spacing: 1.4px;
        }

        /* ILUSTRASI TOPENG HACKER */

        .mask-wrap {
            position: absolute;
            z-index: 2;
            width: min(430px, 74%);
            left: 50%;
            top: 51%;
            transform: translate(-50%, -50%);
            filter: drop-shadow(0 23px 18px rgba(0, 54, 43, .22));
        }

        .mask-wrap svg {
            display: block;
            width: 100%;
            height: auto;
        }

        /* DEKORASI */

        .decor {
            position: absolute;
            z-index: 1;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #eafff8;
            background: #075342;
            box-shadow: 0 12px 28px rgba(0, 61, 47, .15);
            font-weight: 700;
        }

        .decor.code {
            width: 86px;
            height: 86px;
            left: 10%;
            bottom: 27%;
            font-size: 31px;
        }

        .dot {
            position: absolute;
            z-index: 1;
            border-radius: 50%;
            background: rgba(78, 169, 145, .22);
        }

        .dot.one {
            width: 90px;
            height: 90px;
            left: 12%;
            top: 29%;
        }

        .dot.two {
            width: 55px;
            height: 55px;
            right: 12%;
            bottom: 26%;
        }

        .dot.three {
            width: 24px;
            height: 24px;
            right: 26%;
            top: 19%;
        }

        .art-footer {
            position: absolute;
            z-index: 2;
            left: 44px;
            bottom: 27px;
            color: #235749;
            font-size: 12px;
            line-height: 1.6;
        }

        /* BAGIAN KANAN */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 66px 48px 45px;
            position: relative;
            z-index: 3;
        }

        .form-content {
            width: 100%;
            max-width: 430px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: clamp(34px, 4vw, 48px);
            letter-spacing: -.8px;
        }

        .subtitle {
            margin: 0 0 34px;
            color: #b9d5cc;
            font-size: 15px;
            line-height: 1.6;
        }

        /* FORM INPUT */

        .field {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 15px;
            font-weight: 700;
        }

        input,
        textarea,
        select {
            width: 100%;
            border: 1px solid rgba(117, 201, 176, .42);
            border-radius: 14px;
            outline: none;
            padding: 14px 16px;
            color: #effff9;
            background: rgba(0, 25, 21, .48);
            font: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        textarea {
            min-height: 112px;
            resize: vertical;
            line-height: 1.5;
        }

        input::placeholder,
        textarea::placeholder {
            color: #8da9a0;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--mint);
            box-shadow: 0 0 0 3px rgba(92, 197, 168, .14);
        }

        select option {
            color: #123d32;
            background: white;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .hint {
            margin: -8px 0 18px;
            color: #9bbdb1;
            font-size: 12px;
        }

        /* TOMBOL */

        .submit-btn {
            width: 100%;
            border: 0;
            border-radius: 999px;
            padding: 15px 20px;
            color: #073d32;
            background: linear-gradient(100deg, #62d2b2, #3eaa8d);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(35, 174, 137, .19);
            transition: transform .2s, filter .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
        }

        /* PESAN ERROR DAN HASIL */

        .message {
            margin: 0 0 20px;
            border-radius: 12px;
            padding: 13px 15px;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .error {
            color: #ffe7e7;
            background: rgba(176, 49, 62, .22);
            border: 1px solid rgba(255, 130, 140, .35);
        }

        .success {
            color: #eafff6;
            background: rgba(43, 155, 117, .20);
            border: 1px solid rgba(112, 224, 181, .35);
        }

        .result-text {
            display: block;
            margin-top: 7px;
            color: #8ce2c6;
            font-weight: 700;
            white-space: pre-wrap;
        }

        .result-download {
            display: inline-block;
            margin-top: 9px;
            color: #8ce2c6;
        }

        /* FOOTER */

        .bottom-links {
            margin-top: 25px;
            text-align: center;
            color: #d6e8e1;
            font-size: 13px;
            line-height: 1.9;
        }

        .bottom-links a {
            color: #71d5b4;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .bottom-links .small {
            margin-top: 17px;
            color: #8eafa3;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            body {
                padding: 20px;
            }

            .card {
                grid-template-columns: 1fr;
                max-width: 620px;
            }

            .art-panel {
                min-height: 390px;
                border-radius: 25px 25px 42% 42% / 25px 25px 17% 17%;
            }

            .art-panel::before {
                width: 340px;
                height: 340px;
                top: 58%;
            }

            .brand-mark {
                width: 48px;
                height: 48px;
                font-size: 22px;
            }

            .brand-name {
                font-size: 19px;
            }

            .mask-wrap {
                width: min(260px, 54%);
                top: 58%;
            }

            .decor.code {
                width: 60px;
                height: 60px;
                left: 12%;
                bottom: 20%;
                font-size: 22px;
            }

            .art-footer {
                left: 25px;
                bottom: 15px;
                font-size: 10px;
            }

            .form-panel {
                padding: 30px 28px 38px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .art-panel {
                min-height: 310px;
                padding: 25px;
            }

            .mask-wrap {
                width: 210px;
                top: 58%;
            }

            .decor.code {
                left: 7%;
                bottom: 19%;
            }

            .field-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-panel {
                padding: 27px 22px 30px;
            }

            h1 {
                font-size: 34px;
            }
        }
    </style>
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
