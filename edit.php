<?php

require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM devices WHERE DeviceID = ?");
$stmt->execute([$id]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
die("Device not found");
}

$name = $record['DeviceName'];
$description = $record['Description'];
$brand = $record['Brand'];
$price = $record['Price'];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = trim($_POST['DeviceName'] ?? '');
$description = trim($_POST['Description'] ?? '');
$brand = trim($_POST['Brand'] ?? '');
$price = trim($_POST['Price'] ?? '');

if ($name != "" && $brand != "" && is_numeric($price) && $price > 0) {

$stmt = $pdo->prepare("UPDATE devices SET DeviceName = ?, Description = ?, Brand = ?, Price = ? WHERE DeviceID = ?");

$stmt->execute([$name, $description, $brand, $price, $id]);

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
<title>Edit Device</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<h1>Edit Electronic Device</h1>
</header>

<main>

<p><?php echo htmlspecialchars($error); ?></p>

<form method="POST">

<label>Device Name:</label>
<input type="text" name="DeviceName" value="<?php echo htmlspecialchars($name); ?>" required>

<label>Description:</label>
<textarea name="Description"><?php echo htmlspecialchars($description); ?></textarea>

<label>Brand:</label>
<input type="text" name="Brand" value="<?php echo htmlspecialchars($brand); ?>" required>

<label>Price:</label>
<input type="number" name="Price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($price); ?>" required>

<button type="submit">Update Device</button>

</form>

<a href="index.php">Back to Home</a>

</main>

</body>
</html>