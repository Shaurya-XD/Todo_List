<?php

$id = $_GET['id'] ?? '';

if (!empty($id) && is_numeric($id)) {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=todos', 'root', '');
    
    $query = 'UPDATE todos SET is_completed = 1 WHERE id = ?';
    
    $statement = $pdo->prepare($query);
    
    if ($statement->execute([$id])) {
        header('Location: index.php?success=' . urlencode('Todo marked as completed!'));
    } else {
        header('Location: index.php?error=' . urlencode('Failed to mark todo as completed.'));
    }
} else {
    header('Location: index.php?error=' . urlencode('Invalid todo ID.'));
}

exit;