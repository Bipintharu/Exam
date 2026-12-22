<?php
require 'connect.php';

$items = $pdo->query("SELECT * FROM menu_items ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Café Menu Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Café Menu</h1>
        <a href="add.php" class="btn btn-add">Add New Item</a>
    </header>

    <main>
        <?php if (empty($items)): ?>
            <p>No menu items found.</p>
        <?php else: ?>
            <section class="menu-grid">
                <?php foreach ($items as $item): ?>
                    <article class="menu-card">
                        <h2><?= htmlspecialchars($item['item_name']) ?></h2>
                        <p><strong>Category:</strong> <?= htmlspecialchars($item['category']) ?></p>
                        <p><strong>Price:</strong> Rs. <?= htmlspecialchars($item['price']) ?></p>
                        <p><strong>Status:</strong> <?= htmlspecialchars($item['availability']) ?></p>

                        <div class="actions">
                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-edit">Edit</a>
                            <form method="post" action="delete.php">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>