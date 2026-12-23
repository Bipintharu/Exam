<?php
require 'connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_name    = trim($_POST['pet_name'] ?? '');
    $species     = trim($_POST['species'] ?? '');
    

    if ($pet_name === '' ) {
        $error = "Please enter an item name.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO pet (pet_name, species)
             VALUES (:pet_name, :species)"
        );
        $stmt->execute([
            'pet_name'    => $pet_name,
            'species'     => $species,
            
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
    <title>Add Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Add Pet</h1>
        <a href="index.php" class="btn btn-back">Back to Pet</a>
    </header>

    <main>
        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="menu-form">
            <label>Pet Name
                <input type="text" name="pet_name" required>
            </label>

            <label>species
                <select name="species">
                    <option value="Cat">Cat</option>
                    <option value="Mouse">Mouse</option>
                    <option value="Dog">Dog</option>
                </select>
            </label>


           

            <button type="submit" class="btn btn-add">Save Pet</button>
        </form>
    </main>
</body>
</html>