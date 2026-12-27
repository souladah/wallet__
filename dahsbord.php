<?php
require_once 'db.php';
require_once 'auth.php';
session_start();
$username=$_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
</head>
<body>

    <h2>Bonjour <?= htmlspecialchars($username) ?></h2>

    <p>Voulez-vous vraiment vous déconnecter ?</p>

    <form action="logout.php" method="POST">
        <button type="submit">Se déconnecter</button>
    </form>

</body>
</html>