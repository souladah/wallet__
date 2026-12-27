<?php

require_once 'auth.php';
require_once 'db.php';

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: expenses.php");
    exit;
}

$stmt = $conex->prepare(
    "DELETE FROM transactions
     WHERE id = ? AND user_id = ? AND type = 'expense'"
);

$stmt->execute([$id, $_SESSION['user_id']]);

header("Location: expenses.php");
exit;

?>
