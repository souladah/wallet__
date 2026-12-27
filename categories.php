<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$stmt = $conex->prepare(
    "SELECT * FROM categories
     WHERE user_id = ?
     ORDER BY name ASC"
);
$stmt->execute([$_SESSION['user_id']]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes catégories</title>
</head>
<body>

    <h1>Mes catégories</h1>

    <a href="add_category.php">Ajouter une catégorie</a>
    |
    <a href="dashboard.php">Retour au tableau de bord</a>

    <br><br>

    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Type</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= htmlspecialchars($category['name']) ?></td>
                <td><?= htmlspecialchars($category['description'] ?? '') ?></td>
                <td><?= htmlspecialchars($category['type']) ?></td>
                <td>
                    <a href="edit_category.php?id=<?= (int) $category['id'] ?>">Modifier</a>

                    <a href="delete_category.php?id=<?= (int) $category['id'] ?>"
                       onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (empty($categories)): ?>
        <p>Aucune catégorie pour le moment.</p>
    <?php endif; ?>

</body>
</html>
