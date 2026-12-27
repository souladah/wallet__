<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$username = $_SESSION['user_name'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

    <h1>Bienvenue <?= htmlspecialchars($username) ?></h1>

    <h2>Money Tracker</h2>

    <nav>
        <ul>
            <li><a href="incomes.php">Consulter mes revenus</a></li>
            <li><a href="expenses.php">Consulter mes dépenses</a></li>
            <li><a href="categories.php">Gérer mes catégories</a></li>
            <li>
                <form action="logout.php" method="POST">
                    <button type="submit">Déconnexion</button>
                </form>
            </li>
        </ul>
    </nav>

</body>
</html>
