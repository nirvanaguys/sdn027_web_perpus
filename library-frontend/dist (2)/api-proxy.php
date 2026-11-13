<?php
// Penerus /api/* dan /covers/* ke backend supaya frontend di domain ini tidak
// kena CORS (API hanya mengizinkan origin subdomain). Backend tidak diubah.
// ponytail: unggahan berkas dibangun ulang dari $_POST/$_FILES (bukan
// php://input) dan hanya mendukung satu berkas per field; ganti ke proxy
// nginx kalau suatu saat butuh streaming besar atau websocket.

$upstream = 'https://api-perpusdigital.sdn027balikpapanutara.com/';

$path = isset($_GET['p']) ? ltrim($_GET['p'], '/') : '';
unset($_GET['p']);
$query = http_build_query($_GET);
$url = $upstream . $path . ($query === '' ? '' : '?' . $query);

$method = $_SERVER['REQUEST_METHOD'];
$isMultipart = stripos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') === 0;

// Body mentah. Untuk multipart, sebagian SAPI sudah menghabiskannya demi
// mengisi $_POST/$_FILES sehingga hasilnya string kosong — di situlah body
// perlu dibangun ulang, kalau tidak API menerima body kosong dan melaporkan
// "semua kolom wajib diisi" walau form sudah lengkap.
$rawBody = ($method === 'GET' || $method === 'HEAD') ? '' : file_get_contents('php://input');
$rebuildMultipart = $isMultipart && $rawBody === '' && (!empty($_POST) || !empty($_FILES));

// Body yang melebihi post_max_size dibuang PHP sebelum skrip ini jalan,
// sehingga $_POST dan $_FILES kosong. Beri pesan yang jelas, bukan
// "semua kolom wajib diisi".
if ($isMultipart && $rawBody === '' && empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    http_response_code(413);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Unggahan melebihi batas PHP di server ini (post_max_size). Kecilkan berkas atau naikkan batasnya.',
    ]);
    return;
}

$headers = [];
foreach (getallheaders() as $name => $value) {
    $lower = strtolower($name);
    if (in_array($lower, ['host', 'connection', 'content-length', 'accept-encoding'], true)) {
        continue;
    }
    if ($rebuildMultipart && $lower === 'content-type') {
        continue; // curl membuat ulang content-type beserta boundary-nya
    }
    $headers[] = $name . ': ' . $value;
}

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_CUSTOMREQUEST  => $method,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER         => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT        => 120,
    CURLOPT_HTTPHEADER     => $headers,
]);
if ($method !== 'GET' && $method !== 'HEAD') {
    if ($rebuildMultipart) {
        $body = $_POST;
        foreach ($_FILES as $field => $file) {
            if (is_array($file['name'])) {
                continue; // ponytail: field berkas tunggal saja
            }
            $body[$field] = new CURLFile(
                $file['tmp_name'],
                $file['type'] ?: 'application/octet-stream',
                $file['name']
            );
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    } else {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $rawBody);
    }
}

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Proxy gagal: ' . $error]);
    return;
}

http_response_code($status ?: 502);
foreach (explode("\r\n", substr($response, 0, $headerSize)) as $line) {
    $lower = strtolower(strtok($line, ':'));
    if ($line === '' || stripos($line, 'HTTP/') === 0) {
        continue;
    }
    // Panjang/encoding/koneksi dihitung ulang oleh web server tujuan akhir.
    if (in_array($lower, ['content-length', 'transfer-encoding', 'connection', 'content-encoding'], true)) {
        continue;
    }
    header($line);
}
echo substr($response, $headerSize);
