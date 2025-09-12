<?php
require 'classes/Todo.php';

$success_message = $_GET['success'] ?? '';
$error_message = $_GET['error'] ?? '';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=todos', 'root', '');

$query = 'SELECT * FROM todos';

$statement = $pdo->prepare($query);

$statement->execute();

$rows = $statement->fetchAll(PDO::FETCH_ASSOC);

$todos = [];

foreach ($rows as $row) {
    $todo = new Todo($row['description'], $row['due_date']);
    $todo->id = $row['id'];
    if ($row['is_completed']) {
        $todo->markAsCompleted();
    }
    $todos[] = $todo;
}

require 'views/index.html';