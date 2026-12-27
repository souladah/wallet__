<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'];

$stmt = $conex->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'income'");
$stmt->execute([$user_id]);
$total_income = $stmt->fetchColumn() ?? 0;

$stmt = $conex->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'expense'");
$stmt->execute([$user_id]);
$total_expense = $stmt->fetchColumn() ?? 0;

$balance = $total_income - $total_expense;

$stmt = $conex->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'income' AND MONTH(transaction_date) = MONTH(CURRENT_DATE()) AND YEAR(transaction_date) = YEAR(CURRENT_DATE())");
$stmt->execute([$user_id]);
$month_income = $stmt->fetchColumn() ?? 0;

$stmt = $conex->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'expense' AND MONTH(transaction_date) = MONTH(CURRENT_DATE()) AND YEAR(transaction_date) = YEAR(CURRENT_DATE())");
$stmt->execute([$user_id]);
$month_expense = $stmt->fetchColumn() ?? 0;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Bienvenue <?= htmlspecialchars($username) ?></h1>

    <h2>Mes statistiques</h2>

    <p>Total revenus : <?= $total_income ?> DH</p>
    <p>Total dépenses : <?= $total_expense ?> DH</p>
    <p>Solde : <?= $balance ?> DH</p>

    <h2>Ce mois</h2>

    <p>Revenus : <?= $month_income ?> DH</p>
    <p>Dépenses : <?= $month_expense ?> DH</p>

    <a href="incomes.php">Consulter les revenus</a>
    <br><br>

    <a href="expenses.php">Consulter les dépenses</a>
    <br><br>

    <a href="categories.php">Gérer les catégories</a>
    <br><br>

    <a href="logout.php">Déconnexion</a>

</body>
</html>
