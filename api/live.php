<?php
// Optional proxy for Platform Time. Host on any PHP server (e.g. Hostinger),
// put your key below, then set PROXY in index.html to this file's URL + '?no='.
// Keeps the key off the phone and caches each train for 2 minutes to save quota.
$KEY = getenv('RAILRADAR_KEY') ?: 'PASTE_RAILRADAR_KEY_HERE'; // prefer an environment variable
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
$no = preg_replace('/\D/', '', $_GET['no'] ?? '');
if (strlen($no) !== 5) { http_response_code(400); echo '{"success":false,"message":"Bad train number"}'; exit; }
$cache = sys_get_temp_dir() . "/pt-$no.json";
if (is_file($cache) && time() - filemtime($cache) < 120) { readfile($cache); exit; }
$ch = curl_init("https://api.railradar.in/v1/trains/$no/live?includeCoordinates=true");
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15,
  CURLOPT_HTTPHEADER => ["Authorization: Bearer $KEY"]]);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 502;
curl_close($ch);
http_response_code($code);
if ($code === 200 && $body) file_put_contents($cache, $body);
echo $body ?: '{"success":false,"message":"Upstream error"}';
