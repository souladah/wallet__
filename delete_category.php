<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

if ($id !== false) {

    $stmt = $conex->prepare(
        "DELETE FROM categories
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        $id,
        $_SESSION['user_id']
    ]);
}

header('Location: categories.php');
exit;

?>