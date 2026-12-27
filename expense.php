<?php
require_once 'auth.php';
require_once 'db.php';

$stmt = $conex->prepare(
    "SELECT * FROM transactions
     WHERE user_id = ? AND type = 'expense'
     ORDER BY transaction_date DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes depenses</title>
</head>
<body>

    <h1>Mes depenses</h1>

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
            <?php foreach ($expenses as $expense): ?>
                <tr>
                    <td><?= htmlspecialchars($expense['amount']) ?> DH</td>
                    <td><?= htmlspecialchars($expense['description']) ?></td>
                    <td><?= htmlspecialchars($expense['transaction_date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>