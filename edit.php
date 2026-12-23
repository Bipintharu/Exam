<?php
require 'connect.php';

$id = $_GET['id'] ?? $_POST['id'] ?? 0;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_name    = trim($_POST['pet_name'] ?? '');
    $species     = trim($_POST['species'] ?? '');
 

    if ($pet_name === '') {
        $error = "Please enter an pet name.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE Pet
             SET pet_name = :pet_name,
                 species = :species,
                
             WHERE id = :id"
        );
        $stmt->execute([
            'pet_name'    => $pet_name,
            'species'     => $species,
           
            'id'           => $id
        ]);

        header("Location: index.php");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM pet_name WHERE id = :id");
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
    <title>Edit pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edit pet</h1>
        <a href="index.php" class="btn btn-back">Back to pet</a>
    </header>

    <main>
        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="pet-form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">

            <label>Pet Name
                <input type="text" name="pet_name" value="<?= htmlspecialchars($item['pet_name']) ?>" required>
            </label>

            <label>Species
                <select name="species">
                    <option value="Tom" <?= $item['species'] === 'Tom' ? 'selected' : '' ?>>Tom</option>
                    <option value="Jerry" <?= $item['species'] === 'Jerry' ? 'selected' : '' ?>>Jerry</option>
                    <option value="Bob" <?= $item['species'] === 'Bob' ? 'selected' : '' ?>>Bob</option>
                </select>
            </label>

            


            <button type="submit" class="btn btn-edit">Update Pet</button>
        </form>
    </main>
</body>
</html>