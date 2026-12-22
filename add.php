<?php

require_once 'connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = trim($_POST['DeviceName'] ?? '');
$description = trim($_POST['Description'] ?? '');
$brand = trim($_POST['Brand'] ?? '');
$price = trim($_POST['Price'] ?? '');

if ($name != "" && $brand != "" && is_numeric($price) && $price > 0) {

$stmt = $pdo->prepare("INSERT INTO devices (DeviceName, Description, Brand, Price) VALUES (?, ?, ?, ?)");

$stmt->execute([$name, $description, $brand, $price]);

header("Location: index.php");
exit;

}
else {

$error = "Please enter valid device details.";

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Device</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<h1>Add New Electronic Device</h1>
</header>

<main>

<p><?php echo htmlspecialchars($error); ?></p>

<form method="POST">

<label>Device Name:</label>
<input type="text" name="DeviceName" required>

<label>Description:</label>
<textarea name="Description"></textarea>

<label>Brand:</label>
<input type="text" name="Brand" required>

<label>Price:</label>
<input type="number" name="Price" step="0.01" min="0.01" required>

<button type="submit">Add Device</button>

</form>

<a href="index.php">Back to Home</a>

</main>

</body>
</html>