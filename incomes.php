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
     WHERE transactions.user_id = ? AND transactions.type = 'income'
     ORDER BY transactions.transaction_date DESC"
);

$stmt->execute([$_SESSION['user_id']]);
$incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes revenus</title>
</head>
<body>

    <h1>Mes revenus</h1>

    <a href="dashboard.php">Retour au Dashboard</a>

    <br><br>

    <a href="addincome.php">Ajouter un revenu</a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Montant</th>
            <th>Description</th>
            <th>Date</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($incomes as $income): ?>

            <tr>
                <td><?= htmlspecialchars((string)$income['amount']) ?> DH</td>

                <td><?= htmlspecialchars($income['description']) ?></td>

                <td><?= htmlspecialchars($income['transaction_date']) ?></td>

                <td>
                    <?php
                        $category_name = isset($income['category_name']) ? $income['category_name'] : 'Sans catégorie';
                        echo htmlspecialchars($category_name);
                    ?>
                </td>

                <td>
                    <a href="edit_income.php?id=<?= $income['id'] ?>">
                        Modifier
                    </a>

                    <form method="POST" action="delete_income.php"
                          onsubmit="return confirm('Supprimer ce revenu ?')">

                        <input type="hidden" name="id" value="<?= $income['id'] ?>">

                        <button type="submit">Supprimer</button>

                    </form>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

    <?php if (empty($incomes)): ?>
        <p>Aucun revenu pour le moment.</p>
    <?php endif; ?>

</body>
</html>
