<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = :id");
    $stmt->execute(['id' => $_POST['id']]);
}

header("Location: index.php");
exit;
?>