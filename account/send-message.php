<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['id'])) {
        http_response_code(401);
        exit;
    } else if (!$_SESSION["is_admin"]) {
        http_response_code(401);
        exit;
    }

    $message = $_POST["message"];


    send_messages(
        '',
        $message
    );

    header('Location: /account/#send-message');
}

?>
