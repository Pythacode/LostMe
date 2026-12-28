<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = apiAuth();
    
    $input = json_decode(file_get_contents('php://input'), true);
    $msg = $input['$msg'] ?? '';
    $looser = $input['looser'] ?? '';

    if (!isset($msg)) {
        json(400, ['error' => 'Body JSON invalide ou manquant']);
        exit;
    }

    $user_id = $user['id'];

    if ($user_id != 'app') {

        $stmt = $conn->prepare("SELECT COUNT(*) FROM api_requests WHERE user_id = ? AND date >= NOW() - INTERVAL 24 HOUR");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->execute();
        $count = $stmt->get_result()->fetch_row()[0];
        $stmt->close();

        if ($count >= 100) {
            json(429, ['error' => 'Limite de requêtes atteinte. (10/24h glissante)']);
        }
    }

    $stmt = $conn->prepare("INSERT INTO api_requests (`user_id`, `loser`, `message`) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $looser, $msg);

    $stmt->execute();
    $stmt->close();

    send_messages(
        $looser ?? '',
        $msg . ' a decider de vous faire perdre'
    );

    json(200, ['response' => "Messages send !"]);
}

?>
