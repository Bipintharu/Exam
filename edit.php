<?php
require 'connect.php';

$id = $_GET['id'] ?? $_POST['id'] ?? 0;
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
            "UPDATE menu_items
             SET item_name = :item_name,
                 category = :category,
                 price = :price,
                 availability = :availability
             WHERE id = :id"
        );
        $stmt->execute([
            'item_name'    => $item_name,
            'category'     => $category,
            'price'        => $price,
            'availability' => $availability,
            'id'           => $id
        ]);

        header("Location: index.php");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = :id");
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    exit("Item not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edit Menu Item</h1>
        <a href="index.php" class="btn btn-back">Back to Menu</a>
    </header>

    <main>
        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="menu-form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">

            <label>Item Name
                <input type="text" name="item_name" value="<?= htmlspecialchars($item['item_name']) ?>" required>
            </label>

            <label>Category
                <select name="category">
                    <option value="Coffee" <?= $item['category'] === 'Coffee' ? 'selected' : '' ?>>Coffee</option>
                    <option value="Tea" <?= $item['category'] === 'Tea' ? 'selected' : '' ?>>Tea</option>
                    <option value="Pastry" <?= $item['category'] === 'Pastry' ? 'selected' : '' ?>>Pastry</option>
                </select>
            </label>

            <label>Price (Rs.)
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($item['price']) ?>" required>
            </label>

            <label>Availability
                <select name="availability">
                    <option value="In Stock" <?= $item['availability'] === 'In Stock' ? 'selected' : '' ?>>In Stock</option>
                    <option value="Sold Out" <?= $item['availability'] === 'Sold Out' ? 'selected' : '' ?>>Sold Out</option>
                </select>
            </label>

            <button type="submit" class="btn btn-edit">Update Item</button>
        </form>
    </main>
</body>
</html>