<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false) {
    header('Location: expenses.php');
    exit;
}

$stmt = $conex->prepare(
    "DELETE FROM transactions
     WHERE id = ? AND user_id = ? AND type = 'expense'"
);

$stmt->execute([
    $id,
    $_SESSION['user_id']
]);

header('Location: expenses.php');
exit;

?>