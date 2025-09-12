<?php
require 'classes/Todo.php';

$success_message = '';
$error_message = 'There was an error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';
    $due_date = $_POST['due_date'] ?? '';
    
    if (!empty($description) && !empty($due_date)) {
        $pdo = new PDO('mysql:host=127.0.0.1;dbname=todos', 'root', '');
        
        $query = 'INSERT INTO todos (description, due_date, is_completed) VALUES (?, ?, 0)';
        
        $statement = $pdo->prepare($query);
        
        if ($statement->execute([$description, $due_date])) {
            $success_message = 'Todo created successfully!';
        } else {
            $error_message = 'Failed to create todo. Please try again.';
        }
    } else {
        $error_message = 'Please fill in all fields.';
    }
}

require 'views/create.html';