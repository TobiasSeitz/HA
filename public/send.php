<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$topic   = trim($_POST['topic'] ?? 'Anfrage');
$name    = trim($_POST['name'] ?? '');
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    http_response_code(400);
    echo json_encode(['error' => 'Bitte alle Pflichtfelder ausfüllen.']);
    exit;
}

$to      = 'hallo@hitzen-audio.de';
$from    = 'hallo@hitzen-audio.de';
$subject = "[HITZEN audio] $topic von $name";
$body    = "Thema: $topic\nName: $name\nE-Mail: $email\n\nNachricht:\n$message\n";
$headers = "From: HITZEN audio <$from>\r\nReply-To: $email\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";

// Bei Newsletter-Anmeldung zusätzlich lokal in geschützter CSV speichern
if ($topic === 'Newsletter-Anmeldung') {
    $dataDir = __DIR__ . '/admin/data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0750, true);
    }
    $csvFile = $dataDir . '/subscribers.csv';
    $existing = file_exists($csvFile) ? file_get_contents($csvFile) : '';
    if (stripos($existing, $email) === false) {
        $line = date('Y-m-d H:i:s') . ',' . str_replace(["\r", "\n", ","], '', $email) . "\n";
        @file_put_contents($csvFile, $line, FILE_APPEND | LOCK_EX);
    }
}

if (mail($to, $subject, $body, $headers, "-f$from")) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Mailversand fehlgeschlagen.']);
}
