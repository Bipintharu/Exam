<?php
require 'connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name    = trim($_POST['item_name'] ?? '');
    $category     = trim($_POST['category'] ?? '');
    $price        = $_POST['price'] ?? 0;
    $availability = trim($_POST['availability'] ?? '');

    if ($item_name === '' || $price <= 0) {
        $error = "Please enter an item name and a price greater than 0.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO menu_items (item_name, category, price, availability)
             VALUES (:item_name, :category, :price, :availability)"
        );
        $stmt->execute([
            'item_name'    => $item_name,
            'category'     => $category,
            'price'        => $price,
            'availability' => $availability
        ]);

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Add Menu Item</h1>
        <a href="index.php" class="btn btn-back">Back to Menu</a>
    </header>

    <main>
        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="menu-form">
            <label>Item Name
                <input type="text" name="item_name" required>
            </label>

            <label>Category
                <select name="category">
                    <option value="Coffee">Coffee</option>
                    <option value="Tea">Tea</option>
                    <option value="Pastry">Pastry</option>
                </select>
            </label>

            <label>Price (Rs.)
                <input type="number" step="0.01" name="price" required>
            </label>

            <label>Availability
                <select name="availability">
                    <option value="In Stock">In Stock</option>
                    <option value="Sold Out">Sold Out</option>
                </select>
            </label>

            <button type="submit" class="btn btn-add">Save Item</button>
        </form>
    </main>
</body>
</html>