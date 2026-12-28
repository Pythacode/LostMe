<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    apiAuth();

    $stmt = $conn->query("SELECT username FROM users WHERE confirm = 1");

    if (!$stmt) {
        json(500, ['error' => 'Erreur SQL']);
        exit;
    }

    $users = [];
    while ($row = $stmt->fetch_assoc()) {
        $users[] = $row['username'];
    }

    $stmt->close();

    json(200, $users);
}
?>
