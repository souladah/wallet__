<?php
require_once 'auth.php';
require_once 'db.php';

$stmt = $conex->prepare(
    "SELECT * FROM transactions
     WHERE user_id = ? AND type = 'income'
     ORDER BY transaction_date DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes revenus</title>
</head>
<body>

    <h1>Mes revenus</h1>

    <a href="dashboard.php">Retour au dashboard</a>

    <table border="1">
        <thead>
            <tr>
                <th>Montant</th>
                <th>Description</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($incomes as $income): ?>
                <tr>
                    <td><?= htmlspecialchars($income['amount']) ?> DH</td>
                    <td><?= htmlspecialchars($income['description']) ?></td>
                    <td><?= htmlspecialchars($income['transaction_date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>