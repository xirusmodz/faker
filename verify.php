<?php
session_start();
if (!isset($_SESSION['allow_generate'])) {
    die("ACCESS DENIED");
}

$data = json_decode(file_get_contents("keys.json"), true);
$now = time();

/* AUTO FREE KEY 1 DAY, 1 DEVICE */
$key = "XIRUS-" . strtoupper(bin2hex(random_bytes(4))) . "-FREE";

$data['keys'][] = [
    "key" => $key,
    "type" => "FREE",
    "expire" => $now + 86400,
    "devices" => 1,
    "used_devices" => []
];

file_put_contents("keys.json", json_encode($data, JSON_PRETTY_PRINT));
session_destroy();

echo "FREE KEY GENERATED:<br><b>$key</b>";
