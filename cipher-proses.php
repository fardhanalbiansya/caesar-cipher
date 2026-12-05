
<?php

session_start();


// FUNGSI ENKRIPSI DAN DEKRIPSI
function caesarCipher($text, $key, $mode) {

    $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $lower = 'abcdefghijklmnopqrstuvwxyz';

    $result = '';

    for ($i = 0; $i < strlen($text); $i++) {

        $char = $text[$i];

        $upperPosition = strpos($upper, $char);
        $lowerPosition = strpos($lower, $char);

        // HURUF BESAR
        if ($upperPosition !== false) {

            if ($mode === 'enkripsi') {

                $newPosition = ($upperPosition + $key) % 26;

            } else {

                $newPosition = ($upperPosition - $key + 26) % 26;

            }

            $result .= $upper[$newPosition];

        }

        // HURUF KECIL
        elseif ($lowerPosition !== false) {

            if ($mode === 'enkripsi') {

                $newPosition = ($lowerPosition + $key) % 26;

            } else {

                $newPosition = ($lowerPosition - $key + 26) % 26;

            }

            $result .= $lower[$newPosition];

        }

        // SPASI, ANGKA, DAN TANDA BACA
        else {

            $result .= $char;

        }

    }

    return $result;

}


// FUNGSI REDIRECT JIKA TERJADI ERROR
function redirectWithError($message) {

    $_SESSION['error'] = $message;

    header('Location: index.php');

    exit();

}


// MEMERIKSA METODE PENGIRIMAN DATA
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');

    exit();

}


// MENGAMBIL DATA DARI FORM
$text = $_POST['teks'] ?? '';
$keyRaw = $_POST['kunci'] ?? '';
$mode = $_POST['aksi'] ?? '';


// VALIDASI TEKS KOSONG
if (trim($text) === '') {

    $_SESSION['old_key'] = $keyRaw;
    $_SESSION['old_action'] = $mode;

    redirectWithError(
        'Teks tidak boleh kosong. Silakan masukkan pesan.'
    );

}


// VALIDASI KUNCI HARUS ANGKA BULAT
$key = filter_var($keyRaw, FILTER_VALIDATE_INT);

if ($key === false) {

    $_SESSION['old_text'] = $text;
    $_SESSION['old_action'] = $mode;

    redirectWithError(
        'Kunci harus berupa angka bulat.'
    );

}


// VALIDASI KUNCI 1 SAMPAI 25
if ($key < 1 || $key > 25) {

    $_SESSION['old_text'] = $text;
    $_SESSION['old_key'] = $keyRaw;
    $_SESSION['old_action'] = $mode;

    redirectWithError(
        'Kunci harus berada di antara 1 sampai 25.'
    );

}


// VALIDASI PILIHAN AKSI
if ($mode !== 'enkripsi' && $mode !== 'dekripsi') {

    $_SESSION['old_text'] = $text;
    $_SESSION['old_key'] = $keyRaw;

    redirectWithError(
        'Pilihan aksi tidak valid.'
    );

}


// MENJALANKAN PROSES CAESAR CIPHER
$result = caesarCipher($text, $key, $mode);


// MENYIMPAN HASIL KE FILE TXT
$filePath = __DIR__ . DIRECTORY_SEPARATOR . 'hasil.txt';

$saved = file_put_contents(
    $filePath,
    $result,
    LOCK_EX
);


// MEMERIKSA APAKAH FILE BERHASIL DISIMPAN
if ($saved === false) {

    $_SESSION['old_text'] = $text;
    $_SESSION['old_key'] = $keyRaw;
    $_SESSION['old_action'] = $mode;

    redirectWithError(
        'Hasil gagal disimpan. Periksa izin folder proyek.'
    );

}


// MENGIRIM HASIL KE HALAMAN UTAMA
$_SESSION['result'] = $result;
$_SESSION['has_result'] = true;

$_SESSION['old_text'] = $text;
$_SESSION['old_key'] = $keyRaw;
$_SESSION['old_action'] = $mode;


// KEMBALI KE INDEX.PHP
header('Location: index.php');

exit();

?>
