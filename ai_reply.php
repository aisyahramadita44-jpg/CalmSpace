<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

// Mengirim respons JSON
function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Validasi metode request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['error' => 'Metode tidak diizinkan.']);
}

// Membaca pesan
$body = json_decode(file_get_contents('php://input') ?: '', true);
$message = trim((string)($body['message'] ?? ''));

if (!is_array($body) || $message === '' || strlen($message) > 6000) {
    respond(400, ['error' => 'Pesan kosong atau tidak valid.']);
}

if (!function_exists('curl_init')) {
    respond(500, ['error' => 'PHP cURL belum aktif di XAMPP.']);
}

// Konfigurasi Ollama
$ollamaUrl = 'http://127.0.0.1:11434/api/chat';
$model = 'qwen2.5:1.5b';

// Identitas CalmSpace AI
$messages = [[
    'role' => 'system',
    'content' => 'Kamu adalah CalmSpace AI, pendamping self-care yang ramah, suportif, dan tidak menghakimi. Jawab menggunakan Bahasa Indonesia yang alami dan sesuai usia remaja. Tanggapi cerita pengguna secara spesifik, berikan saran kecil yang aman dan realistis, jangan mengaku sebagai psikolog atau memberikan diagnosis. Jangan meminta data pribadi sensitif. Jika pengguna menyampaikan bahwa dirinya tidak aman atau ingin menyakiti diri, tanggapi dengan empati dan arahkan untuk segera mencari pendampingan orang dewasa tepercaya serta bantuan darurat setempat. Gunakan paragraf yang rapi dan teks biasa.'
]];

// Memasukkan riwayat chat
$history = $body['history'] ?? [];

if (is_array($history)) {
    foreach (array_slice($history, -10) as $item) {
        if (!is_array($item)) {
            continue;
        }

        $role = $item['role'] ?? '';
        $content = trim((string)($item['content'] ?? ''));

        if (
            in_array($role, ['user', 'assistant'], true) &&
            $content !== ''
        ) {
            $messages[] = [
                'role' => $role,
                'content' => substr($content, 0, 1500)
            ];
        }
    }
}

// Pastikan pesan terbaru terkirim
$last = end($messages);

if ($last['role'] !== 'user' || $last['content'] !== $message) {
    $messages[] = [
        'role' => 'user',
        'content' => $message
    ];
}

// Data untuk Ollama
$payload = [
    'model' => $model,
    'messages' => $messages,
    'stream' => false,
    'options' => [
        'temperature' => 0.7
    ]
];

// Menghubungi Ollama
$ch = curl_init($ollamaUrl);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 180
]);

$result = curl_exec($ch);
$error = curl_error($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

// Penanganan error
if ($result === false) {
    respond(502, [
        'error' => 'Ollama tidak dapat dihubungi. Pastikan Ollama aktif. ' . $error
    ]);
}

$data = json_decode($result, true);

if (!is_array($data) || $status < 200 || $status >= 300) {
    respond(502, [
        'error' => $data['error'] ?? 'Terjadi kesalahan saat meminta jawaban AI.'
    ]);
}

// Mengambil jawaban
$reply = trim((string)($data['message']['content'] ?? ''));

if ($reply === '') {
    respond(502, ['error' => 'AI tidak memberikan jawaban.']);
}

// Membersihkan karakter baris baru
$reply = str_replace(
    ["\\r\\n", "\\n", "\\r"],
    "\n",
    $reply
);

respond(200, ['reply' => $reply]);
