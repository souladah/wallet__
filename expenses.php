<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$category_id = $_GET['category_id'] ?? '';
$date_debut = $_GET['date_debut'] ?? '';
$date_fin = $_GET['date_fin'] ?? '';
$sort = $_GET['sort'] ?? 'date_desc';

$stmt = $conex->prepare(
    "SELECT id, name FROM categories
     WHERE user_id = ? AND type IN ('expense', 'both')
     ORDER BY name ASC"
);

$stmt->execute([$_SESSION['user_id']]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT transactions.*, categories.name AS category_name
        FROM transactions
        LEFT JOIN categories ON transactions.category_id = categories.id
        WHERE transactions.user_id = ? AND transactions.type = 'expense'";

$params = [$_SESSION['user_id']];

if ($category_id != '') {
    $sql .= " AND transactions.category_id = ?";
    $params[] = $category_id;
}

if ($date_debut != '') {
    $sql .= " AND transactions.transaction_date >= ?";
    $params[] = $date_debut;
}

if ($date_fin != '') {
    $sql .= " AND transactions.transaction_date <= ?";
    $params[] = $date_fin;
}

if ($sort === 'amount_asc') {
    $sql .= " ORDER BY transactions.amount ASC";
} elseif ($sort === 'amount_desc') {
    $sql .= " ORDER BY transactions.amount DESC";
} elseif ($sort === 'date_asc') {
    $sql .= " ORDER BY transactions.transaction_date ASC";
} else {
    $sql .= " ORDER BY transactions.transaction_date DESC";
}

$stmt = $conex->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes dépenses</title>
</head>
<body>

<h1>Mes dépenses</h1>

<a href="addexpense.php">Ajouter une dépense</a>

<h2>Filtres et tri</h2>

<form method="GET">

    <label>Catégorie :</label>

    <select name="category_id">
        <option value="">Toutes les catégories</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>" <?= $category['id'] == $category_id ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <br><br>

    <label>Du :</label>
    <input type="date" name="date_debut" value="<?= htmlspecialchars($date_debut) ?>">

    <label>Au :</label>
    <input type="date" name="date_fin" value="<?= htmlspecialchars($date_fin) ?>">

    <br><br>

    <label>Trier par :</label>

    <select name="sort">
        <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date récente</option>
        <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date ancienne</option>
        <option value="amount_asc" <?= $sort === 'amount_asc' ? 'selected' : '' ?>>Montant croissant</option>
        <option value="amount_desc" <?= $sort === 'amount_desc' ? 'selected' : '' ?>>Montant décroissant</option>
    </select>

    <br><br>

    <button type="submit">Filtrer</button>
    <a href="expenses.php">Réinitialiser</a>

</form>

<h2>Liste des dépenses</h2>

<table border="1">
    <tr>
        <th>Montant</th>
        <th>Description</th>
        <th>Date</th>
        <th>Catégorie</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($expenses as $expense): ?>
        <tr>
            <td><?= htmlspecialchars($expense['amount']) ?> DH</td>
            <td><?= htmlspecialchars($expense['description']) ?></td>
            <td><?= htmlspecialchars($expense['transaction_date']) ?></td>
            <td><?= htmlspecialchars($expense['category_name'] ?? 'Sans catégorie') ?></td>
            <td>
                <a href="edit_expense.php?id=<?= $expense['id'] ?>">Modifier</a>

                <form method="POST" action="delete_expense.php">
                    <input type="hidden" name="id" value="<?= $expense['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php if (empty($expenses)): ?>
    <p>Aucune dépense trouvée.</p>
<?php endif; ?>

<br>
<a href="dashboard.php">Retour au tableau de bord</a>

</body>
</html>