<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$stmt = $conex->prepare(
    "SELECT transactions.id,
            transactions.amount,
            transactions.description,
            transactions.transaction_date,
            categories.name AS category_name
     FROM transactions
     LEFT JOIN categories ON transactions.category_id = categories.id
     WHERE transactions.user_id = ? AND transactions.type = 'expense'
     ORDER BY transactions.transaction_date DESC"
);

$stmt->execute([$_SESSION['user_id']]);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes dépenses</title>
</head>
<body>

    <h1>Mes dépenses</h1>

    <a href="dashboard.php">Retour au Dashboard</a>

    <br><br>

    <a href="addexpense.php">Ajouter une dépense</a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Montant</th>
            <th>Description</th>
            <th>Date</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($expenses as $expense): ?>

            <tr>
                <td><?= htmlspecialchars((string)$expense['amount']) ?> DH</td>

                <td><?= htmlspecialchars($expense['description']) ?></td>

                <td><?= htmlspecialchars($expense['transaction_date']) ?></td>

                <td>
                    <?php
                        $category_name = isset($expense['category_name']) ? $expense['category_name'] : 'Sans catégorie';
                        echo htmlspecialchars($category_name);
                    ?>
                </td>

                <td>
                    <a href="edit_expense.php?id=<?= $expense['id'] ?>">
                        Modifier
                    </a>

                    <form method="POST" action="delete_expense.php"
                          onsubmit="return confirm('Supprimer cette dépense ?')">

                        <input type="hidden" name="id" value="<?= $expense['id'] ?>">

                        <button type="submit">Supprimer</button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

    <?php if (empty($expenses)): ?>
        <p>Aucune dépense pour le moment.</p>
    <?php endif; ?>

</body>
</html>
