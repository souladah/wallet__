<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $type = $_POST['type'];

    if (empty($name)) {
        $error = 'Le nom est obligatoire.';
    } elseif (!in_array($type, ['income', 'expense', 'both'])) {
        $error = 'Type de catégorie invalide.';
    } else {

        $stmt = $conex->prepare(
            "SELECT id FROM categories
             WHERE name = ? AND type = ? AND user_id = ?"
        );

        $stmt->execute([$name, $type, $_SESSION['user_id']]);

        if ($stmt->fetch()) {
            $error = 'Cette catégorie existe déjà.';
        } else {

            $stmt = $conex->prepare(
                "INSERT INTO categories (name, description, type, user_id)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $description,
                $type,
                $_SESSION['user_id']
            ]);

            header('Location: categories.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une catégorie</title>
</head>
<body>

    <h1>Ajouter une catégorie</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="name">Nom :</label>
        <input type="text" id="name" name="name" required>

        <br><br>

        <label for="description">Description :</label>
        <textarea id="description" name="description"></textarea>

        <br><br>

        <label for="type">Type :</label>
        <select id="type" name="type">
            <option value="income">Revenu</option>
            <option value="expense">Dépense</option>
            <option value="both">Les deux</option>
        </select>

        <br><br>

        <button type="submit">Ajouter</button>

    </form>

    <br>
    <a href="categories.php">Retour aux catégories</a>

</body>
</html>
