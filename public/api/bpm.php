<?php
/**
 * HITZEN audio – Song-to-BPM Proxy für one.com (DSGVO-freundlich, First-Party)
 * Primär: GetSongBPM API (optional mit API-Key)
 * Standard / Fallback: Deezer Public Search API (inkl. Cover-Bild)
 */

// Optionaler First-Party Cover-Proxy (nur für Deezer CDN)
if (!empty($_GET['cover'])) {
    $coverUrl = $_GET['cover'];
    if (preg_match('#^https://(e-cdns-images\.dzcdn\.net|cdn-images\.dzcdn\.net)/images/cover/[a-zA-Z0-9/_-]+\.jpg$#', $coverUrl)) {
        header('Content-Type: image/jpeg');
        header('Cache-Control: public, max-age=86400');
        $img = @file_get_contents($coverUrl);
        if ($img !== false) {
            echo $img;
            exit;
        }
    }
    http_response_code(404);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$getSongBpmKey = '';
$results = [];

function httpGetJson(string $url): ?array {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => 'HITZEN-audio-Metronome/1.0 (+https://www.hitzen-audio.de)'
        ]);
        $res = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code === 200 && $res) {
            return json_decode($res, true);
        }
        return null;
    }
    $ctx = stream_context_create(['http' => ['timeout' => 5, 'header' => "User-Agent: HITZEN-audio-Metronome/1.0\r\n"]]);
    $res = @file_get_contents($url, false, $ctx);
    return $res ? json_decode($res, true) : null;
}

// 1. Primär: GetSongBPM (falls Key konfiguriert)
if ($getSongBpmKey !== '') {
    $url = 'https://api.getsong.co/search/?api_key=' . urlencode($getSongBpmKey) . '&type=song&lookup=' . urlencode($q);
    $data = httpGetJson($url);
    if (!empty($data['search']) && is_array($data['search'])) {
        foreach (array_slice($data['search'], 0, 8) as $item) {
            $bpm = isset($item['tempo']) ? (int)round((float)$item['tempo']) : 0;
            if ($bpm >= 30 && $bpm <= 260) {
                $results[] = [
                    'title' => $item['title'] ?? '',
                    'artist' => $item['artist']['name'] ?? '',
                    'bpm' => $bpm,
                    'timeSig' => $item['time_sig'] ?? null,
                    'cover' => null,
                    'source' => 'getsongbpm'
                ];
            }
        }
    }
}

// 2. Standard / Fallback: Deezer Public API (kein Key nötig, inkl. Cover)
if (empty($results)) {
    $searchUrl = 'https://api.deezer.com/search?limit=8&q=' . urlencode($q);
    $searchData = httpGetJson($searchUrl);
    if (!empty($searchData['data']) && is_array($searchData['data'])) {
        foreach (array_slice($searchData['data'], 0, 6) as $track) {
            $bpm = isset($track['bpm']) ? (int)round((float)$track['bpm']) : 0;
            if ($bpm === 0 && !empty($track['id'])) {
                $detail = httpGetJson('https://api.deezer.com/track/' . (int)$track['id']);
                if (!empty($detail['bpm'])) {
                    $bpm = (int)round((float)$detail['bpm']);
                }
            }
            if ($bpm >= 30 && $bpm <= 260) {
                $rawCover = $track['album']['cover_small'] ?? null;
                $coverProxy = $rawCover ? '/api/bpm.php?cover=' . urlencode($rawCover) : null;
                $results[] = [
                    'title' => $track['title'] ?? '',
                    'artist' => $track['artist']['name'] ?? '',
                    'bpm' => $bpm,
                    'timeSig' => null,
                    'cover' => $coverProxy,
                    'source' => 'deezer'
                ];
            }
        }
    }
}

echo json_encode(['results' => $results]);
