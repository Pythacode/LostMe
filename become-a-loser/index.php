<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

function fatal_error($message) {
    $link = '/become-a-loser/';
    $button = 'Revenir à la page d\'inscription';
    include 'result.html';
    exit();
}

if (isset($_SESSION['id'])) {
    header("Location: /logout/");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $callbackUrl = "https://" . $_SERVER['HTTP_HOST'] . "/become-a-loser/discord-callback.php";
    $_SESSION['discord_state'] = bin2hex(random_bytes(16));
    $state = $_SESSION['discord_state'];

    $discordOAuthUrl = "https://discord.com/oauth2/authorize" .
        "?client_id=1060667414225895474" .
        "&redirect_uri=" . urlencode($callbackUrl) .
        "&response_type=code" .
        "&scope=identify+email+applications.commands" .
        "&integration_type=1" .
        "&prompt=consent" .
        "&state=$state";

    include 'index.html';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Récupérer le nom d'utilisateur depuis le formulaire
    $username = $_POST['username'];
    $method = $_POST['method'];

    // Vérifier si le nom existe déjà
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        fatal_error("Ce nom d'utilisateur est déjà pris.");
    }

    $freeID = $_POST['freeID'];

    if ($method === 'free') {
        // Vérifier si la clé d'API existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE freeID = ?");
        $stmt->bind_param("s", $freeID);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            fatal_error("Cet utilisateur Free est déjà utilisé.");
        }
    }

    $confirmCode = mt_rand(1000, max: 9999);

    $confirmed = 0;
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO `users`(`username`, `password`, `email`, `confirm`, `verifCode`, `freeID`, `APIkey`, `method`) VALUES  (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiisss", $username, $password, $_POST['mail'], $confirmed, $confirmCode, $freeID, $_POST['APIkey'], $method);

    $stmt->execute();
    $stmt->close();
    $conn->commit();

    if ($method == 'free') {

        $message = "LostMe\n\nVotre code de confirmation pour finaliser la création de votre compte est " . $confirmCode;

        send_messages($username, $message);

        $message = 'Un code de confirmation vous à été envoyer par SMS.';
        $link = '/become-a-loser/confirm/';
        $button = 'Finaliser mon inscription';

        include 'result.html';

    } else if ($method == 'mailSubmit') {

        $message = "LostMe\n\nVotre code de confirmation pour finaliser la création de votre compte est " . $confirmCode;
        send_message(['method' => 'mailSubmit', 'email' => $_POST['mail']], $message, '');

        $message = 'Un code de confirmation vous à été envoyer par mail.';
        $link = '/become-a-loser/confirm/';
        $button = 'Finaliser mon inscription';

        include 'result.html';

    }
}

?>
