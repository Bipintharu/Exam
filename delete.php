<?php

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {

$stmt = $pdo->prepare("DELETE FROM devices WHERE DeviceID = ?");

$stmt->execute([$id]);

}

}

header("Location: index.php");
exit;

?>