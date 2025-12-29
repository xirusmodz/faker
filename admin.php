<?php
$data = json_decode(file_get_contents("keys.json"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $type = $_POST['type'];
    $days = (int)$_POST['days'];
    $dev  = (int)$_POST['devices'];

    $key = "XIRUS-" . strtoupper(bin2hex(random_bytes(4))) . "-" . $type;

    $data['keys'][] = [
        "key"=>$key,
        "type"=>$type,
        "expire"=> time() + ($days * 86400),
        "devices"=>$dev,
        "used_devices"=>[]
    ];

    file_put_contents("keys.json", json_encode($data, JSON_PRETTY_PRINT));
}
?>

<h2>ADMIN PANEL</h2>

<form method="post">
<select name="type">
<option value="FREE">FREE</option>
<option value="VIP">VIP</option>
</select><br>
<input type="number" name="days" placeholder="Days" required><br>
<input type="number" name="devices" placeholder="Devices" required><br>
<button type="submit">GENERATE KEY</button>
</form>

<hr>
<h3>ALL KEYS</h3>

<?php foreach ($data['keys'] as $k): ?>
<div style="border:1px solid #000;margin:5px;padding:5px">
<b><?= $k['key'] ?></b><br>
Type: <?= $k['type'] ?><br>
Expire: <?= date("d-m-Y",$k['expire']) ?><br>
Devices: <?= count($k['used_devices']) ?>/<?= $k['devices'] ?>
</div>
<?php endforeach; ?>
