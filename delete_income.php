<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

if ($id === false) {
    header('Location: incomes.php');
    exit;
}

$stmt = $conex->prepare(
    "DELETE FROM transactions
     WHERE id = ? AND user_id = ? AND type = 'income'"
);

$stmt->execute([
    $id,
    $_SESSION['user_id']
]);

header('Location: incomes.php');
exit;

?>