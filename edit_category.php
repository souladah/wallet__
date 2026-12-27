<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: categories.php');
    exit;
}

$stmt = $conex->prepare(
    "SELECT * FROM categories
     WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $_SESSION['user_id']]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: categories.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = $_POST['type'] ?? '';

    if ($name === '') {
        $error = 'Le nom est obligatoire.';
    } elseif (!in_array($type, ['income', 'expense', 'both'], true)) {
        $error = 'Type de catégorie invalide.';
    } else {
        $stmt = $conex->prepare(
            "UPDATE categories
             SET name = ?, description = ?, type = ?
             WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([
            $name,
            $description,
            $type,
            $id,
            $_SESSION['user_id']
        ]);

        header('Location: categories.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie</title>
</head>
<body>

    <h1>Modifier une catégorie</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="name">Nom :</label>
        <input type="text"
               id="name"
               name="name"
               value="<?= htmlspecialchars($category['name']) ?>"
               required>

        <br><br>

        <label for="description">Description :</label>
        <textarea id="description"
                  name="description"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>

        <br><br>

        <label for="type">Type :</label>
        <select id="type" name="type">
            <option value="income" <?= $category['type'] === 'income' ? 'selected' : '' ?>>Revenu</option>
            <option value="expense" <?= $category['type'] === 'expense' ? 'selected' : '' ?>>Dépense</option>
            <option value="both" <?= $category['type'] === 'both' ? 'selected' : '' ?>>Les deux</option>
        </select>

        <br><br>

        <button type="submit">Modifier</button>
    </form>

    <br>
    <a href="categories.php">Retour aux catégories</a>

</body>
</html>
