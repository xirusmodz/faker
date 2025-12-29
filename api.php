<?php
header("Content-Type: application/json");

$keyInput = $_GET['key'] ?? '';
$device   = $_GET['device'] ?? '';

if ($keyInput === '' || $device === '') {
    echo json_encode(["status"=>false,"msg"=>"KEY_OR_DEVICE_MISSING"]);
    exit;
}

$data = json_decode(file_get_contents("keys.json"), true);
$now = time();

foreach ($data['keys'] as &$k) {

    if ($k['key'] === $keyInput) {

        if ($k['expire'] < $now) {
            echo json_encode(["status"=>false,"msg"=>"KEY_EXPIRED"]);
            exit;
        }

        if (!in_array($device, $k['used_devices'])) {
            if (count($k['used_devices']) >= $k['devices']) {
                echo json_encode(["status"=>false,"msg"=>"DEVICE_LIMIT_REACHED"]);
                exit;
            }
            $k['used_devices'][] = $device;
            file_put_contents("keys.json", json_encode($data, JSON_PRETTY_PRINT));
        }

        echo json_encode([
            "status"=>true,
            "msg"=>"KEY_VALID",
            "type"=>$k['type']
        ]);
        exit;
    }
}

echo json_encode(["status"=>false,"msg"=>"INVALID_KEY"]);
