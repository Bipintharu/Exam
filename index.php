<?php

require_once 'connect.php';

$stmt = $pdo->query("SELECT * FROM devices ORDER BY DeviceID DESC");

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
<title>Electronic Device Management</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<h1>Electronic Device Management System</h1>
<p>Manage your electronic devices easily</p>
</header>

<main>

<div class="cards">

<div class="card">
<h3>Total Devices</h3>
<p><?php echo count($records); ?></p>
</div>

<div class="card">
<h3>Device Management</h3>
<p>Add, edit and delete devices</p>
</div>

</div>

<a href="add.php" class="btn">Add New Device</a>

<h2>All Electronic Devices</h2>

<table>

<tr>
<th>ID</th>
<th>Device Name</th>
<th>Description</th>
<th>Brand</th>
<th>Price</th>
<th>Actions</th>
</tr>

<?php foreach ($records as $record) { ?>

<tr>

<td><?php echo $record['DeviceID']; ?></td>

<td><?php echo htmlspecialchars($record['DeviceName']); ?></td>

<td><?php echo htmlspecialchars($record['Description']); ?></td>

<td><?php echo htmlspecialchars($record['Brand']); ?></td>

<td><?php echo number_format((float)$record['Price'], 2); ?></td>

<td class="actions">

<a href="edit.php?id=<?php echo $record['DeviceID']; ?>">Edit</a>

<form method="POST" action="delete.php">

<input type="hidden" name="id" value="<?php echo $record['DeviceID']; ?>">

<button type="submit" onclick="return confirm('Are you sure you want to delete?')">Delete</button>

</form>

</td>

</tr>

<?php } ?>

<?php if (empty($records)) { ?>

<tr>
<td colspan="6">No devices found.</td>
</tr>

<?php } ?>

</table>

</main>

</body>
</html>