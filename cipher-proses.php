<?php
session_start();

function wantsJsonResponse() {
    return isset($_SERVER['HTTP_ACCEPT'])
        && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
}

function sendJsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');

    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        http_response_code(500);
        $json = '{"success":false,"error":"Respons server tidak dapat diproses."}';
    }

    echo $json;
    exit();
}

function filenamePart($value) {
    $part = preg_replace('/[^A-Za-z0-9]+/', ' ', trim((string) $value));
    $part = rtrim(substr(trim(preg_replace('/\s+/', ' ', $part)), 0, 32));

    return $part !== '' ? $part : 'teks';
}

function downloadFilename($text, $result) {
    return filenamePart($text) . '_' . filenamePart($result) . '.txt';
}

function finishWithError($message, $text, $keyRaw, $mode, $status = 422) {
    if (wantsJsonResponse()) {
        sendJsonResponse([
            'success' => false,
            'error' => $message
        ], $status);
    }

    $_SESSION['error'] = $message;
    $_SESSION['old_text'] = $text;
    $_SESSION['old_key'] = $keyRaw;
    $_SESSION['old_action'] = $mode;

    header('Location: index.php');
    exit();
}

function caesarCipher($text, $key, $mode) {
    $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $lower = 'abcdefghijklmnopqrstuvwxyz';
    $result = '';

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        $upperPosition = strpos($upper, $char);
        $lowerPosition = strpos($lower, $char);

        if ($upperPosition !== false) {
            $newPosition = $mode === 'enkripsi'
                ? ($upperPosition + $key) % 26
                : ($upperPosition - $key + 26) % 26;
            $result .= $upper[$newPosition];
        } elseif ($lowerPosition !== false) {
            $newPosition = $mode === 'enkripsi'
                ? ($lowerPosition + $key) % 26
                : ($lowerPosition - $key + 26) % 26;
            $result .= $lower[$newPosition];
        } else {
            $result .= $char;
        }
    }

    return $result;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (wantsJsonResponse()) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Permintaan tidak valid.'
        ], 405);
    }

    header('Location: index.php');
    exit();
}

$text = $_POST['teks'] ?? '';
$keyRaw = $_POST['kunci'] ?? '';
$mode = $_POST['aksi'] ?? '';

if (!is_string($text)) {
    $text = '';
}
if (!is_string($keyRaw)) {
    $keyRaw = '';
}
if (!is_string($mode)) {
    $mode = '';
}

if (trim($text) === '') {
    finishWithError('Teks tidak boleh kosong. Silakan masukkan pesan.', $text, $keyRaw, $mode);
}

$key = filter_var($keyRaw, FILTER_VALIDATE_INT);
if ($key === false) {
    finishWithError('Kunci harus berupa angka bulat.', $text, $keyRaw, $mode);
}

if ($key < 1 || $key > 25) {
    finishWithError('Kunci harus berada di antara 1 sampai 25.', $text, $keyRaw, $mode);
}

if ($mode !== 'enkripsi' && $mode !== 'dekripsi') {
    finishWithError('Pilihan aksi tidak valid.', $text, $keyRaw, $mode);
}

$result = caesarCipher($text, $key, $mode);
$filePath = __DIR__ . DIRECTORY_SEPARATOR . 'hasil.txt';
$saved = file_put_contents($filePath, $result, LOCK_EX);

if ($saved === false) {
    finishWithError(
        'Hasil gagal disimpan. Periksa izin folder proyek.',
        $text,
        $keyRaw,
        $mode,
        500
    );
}

$downloadName = downloadFilename($text, $result);

if (wantsJsonResponse()) {
    sendJsonResponse([
        'success' => true,
        'result' => $result,
        'download_name' => $downloadName
    ]);
}

$_SESSION['result'] = $result;
$_SESSION['download_name'] = $downloadName;
$_SESSION['has_result'] = true;
$_SESSION['old_text'] = $text;
$_SESSION['old_key'] = $keyRaw;
$_SESSION['old_action'] = $mode;

header('Location: index.php');
exit();
