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
$subject = "[HITZEN audio] $topic von $name";
$body    = "Thema: $topic\nName: $name\nE-Mail: $email\n\nNachricht:\n$message\n";
$headers = "From: noreply@hitzen-audio.de\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Mailversand fehlgeschlagen.']);
}
