<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$errors = [];

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: incomes.php");
    exit;
}

$stmt = $conex->prepare(
    "SELECT * FROM transactions
     WHERE id = ? AND user_id = ? AND type = 'income'"
);

$stmt->execute([$id, $_SESSION['user_id']]);
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaction) {
    header("Location: incomes.php");
    exit;
}

$amount = $transaction['amount'];
$description = $transaction['description'];
$transaction_date = $transaction['transaction_date'];
$category_id = $transaction['category_id'] ?? '';
$new_category = '';

$stmt = $conex->prepare(
    "SELECT id, name FROM categories
     WHERE user_id = ? AND type='income'
     ORDER BY name ASC"
);

$stmt->execute([$_SESSION['user_id']]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $amount = $_POST['amount'] ?? '';
    $description = $_POST['description'] ?? '';
    $transaction_date = $_POST['transaction_date'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $new_category = $_POST['new_category'] ?? '';

    if ($amount === '' || $description === '' || $transaction_date === '') {
        $errors[] = "Tous les champs sont obligatoires.";
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $errors[] = "Le montant doit être supérieur à zéro.";
    }

    if (empty($errors)) {

        if ($new_category !== '') {

            $stmt = $conex->prepare(
                "INSERT INTO categories (name, type, user_id)
                 VALUES (?, 'income', ?)"
            );

            $stmt->execute([$new_category, $_SESSION['user_id']]);
            $category_id = $conex->lastInsertId();

        } elseif ($category_id !== '') {

            $stmt = $conex->prepare(
                "SELECT id FROM categories
                 WHERE id = ? AND user_id = ?
                 AND type IN ('income', 'both')"
            );

            $stmt->execute([$category_id, $_SESSION['user_id']]);

            if (!$stmt->fetch()) {
                $errors[] = "Catégorie invalide.";
            }

        } else {
            $category_id = null;
        }
    }

    if (empty($errors)) {

        $stmt = $conex->prepare(
            "UPDATE transactions
             SET amount = ?, description = ?,
                 transaction_date = ?, category_id = ?
             WHERE id = ? AND user_id = ? AND type = 'income'"
        );

        $stmt->execute([
            $amount,
            $description,
            $transaction_date,
            $category_id,
            $id,
            $_SESSION['user_id']
        ]);

        header("Location: incomes.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un revenu</title>
</head>
<body>

    <h1>Modifier un revenu</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <label>Montant :</label>
        <input type="number" name="amount" step="0.01" min="0.01"
               value="<?= htmlspecialchars((string)$amount) ?>" required>

        <br><br>

        <label>Description :</label>
        <input type="text" name="description"
               value="<?= htmlspecialchars($description) ?>" required>

        <br><br>

        <label>Date :</label>
        <input type="date" name="transaction_date"
               value="<?= htmlspecialchars($transaction_date) ?>" required>

        <br><br>

        <label>Catégorie :</label>
        <select name="category_id">
            <option value="">Sans catégorie</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= $category_id == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Ou nouvelle catégorie :</label>
        <input type="text" name="new_category"
               value="<?= htmlspecialchars($new_category) ?>">

        <br><br>

        <button type="submit">Modifier</button>

    </form>

    <br>
    <a href="incomes.php">Retour aux revenus</a>

</body>
</html>
