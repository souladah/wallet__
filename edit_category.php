<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false) {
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

$name = $category['name'];
$description = $category['description'];
$type = $category['type'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $type = $_POST['type'];

    if (empty($name)) {
        $errors[] = "Le nom est obligatoire.";
    } elseif (!in_array($type, ['income', 'expense', 'both'])) {
        $errors[] = "Type invalide.";
    }

    if (empty($errors)) {
        $stmt = $conex->prepare(
            "SELECT id FROM categories
             WHERE name = ? AND type = ? AND user_id = ? AND id != ?"
        );
        $stmt->execute([$name, $type, $_SESSION['user_id'], $id]);

        if ($stmt->fetch()) {
            $errors[] = "Cette catégorie existe déjà.";
        }
    }

    if (empty($errors)) {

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
    <title>Modifier une catégorie</title>
</head>

<body>

    <h1>Modifier une catégorie</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST">

        <label>Nom :</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($name) ?>" required>

        <br><br>

        <label>Description :</label>
        <textarea name="description"><?= htmlspecialchars($description ?? '') ?></textarea>

        <br><br>

        <label>Type :</label>
        <select name="type">
            <option value="income" <?= $type === 'income' ? 'selected' : '' ?>>Revenu</option>
            <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>Dépense</option>
            <option value="both" <?= $type === 'both' ? 'selected' : '' ?>>Les deux</option>
        </select>

        <br><br>

        <button type="submit">Modifier</button>

    </form>

    <br>
    <a href="categories.php">Retour</a>

</body>
</html>