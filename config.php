<?php

session_start();

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->safeLoad();

$id = getenv('ID');
$pass = getenv('PASS');

$DB_host = getenv('DB_HOST');
$DB_user = getenv('DB_USER');
$DB_pass = getenv('DB_PASS');
$DB_name = getenv('DB_NAME');
$DB_port = getenv('DB_PORT');

$clientId = getenv('CLIENT_ID');
$clientSecret = getenv('CLIENT_SECRET');
$botToken = getenv('BOT_TOKEN');

$conn = new mysqli($DB_host, $DB_user, $DB_pass, $DB_name, $DB_port);

if ($conn->connect_error) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Connexion BDD échouée : ' . $conn->connect_error]);
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_mail($body, $subject, $to, $from, $fromName) {
    $fromEmail = $from . "@lostme.nathanaelle.org";

    $mail = new PHPMailer(true);

    
    try {
        $mail->isSMTP();
        $mail->Host = 'mail.infomaniak.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $_ENV["MAIL_PASS"];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        
        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($to);
        

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $result = $mail->send();
        return $result;

    } catch (Exception $e) {
        error_log("[SEND_ERROR] à $to : " . $mail->ErrorInfo);
        return false;
    }
}

function send_message(array $row, string $message, string $botToken) {
    if ($row['method'] == 'free') {
        $url = "https://smsapi.free-mobile.fr/sendmsg?user=" . $row['freeID'] . "&pass=" . $row['APIkey'] . "&msg=" . urlencode($message);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else if ($row['method'] == 'discord') {
        
        $channelId = $row["channelID"];

        $url = "https://discord.com/api/v10/channels/$channelId/messages";

        $data = [
            "content" => $message
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bot $botToken",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);                
    } else if ($row['method'] == 'mailSubmit') {

        try {
            send_mail(str_replace("\n", "<br>", $message), 'You lose', $row['email'], 'youlose', 'LostMe'); 
        } catch (\Exception $e) {
            echo $e->getMessage();
        }

    }
}

function send_messages($loser, $message) {
    global $conn, $botToken;
    if ($loser == '') {

        $stmt = $conn->prepare("SELECT `confirm`, `freeID`, `APIkey`, `method`, `channelID`, `email` FROM `users`");
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        foreach ($rows as $row) {
            send_message($row, $message, $botToken);
        }

    } else {
        $stmt = $conn->prepare("SELECT `confirm`, `freeID`, `APIkey`, `method`, `channelID`, `email` FROM `users` WHERE `username` = ?");
        $stmt->bind_param("s", $loser);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        send_message($row, $message, $botToken);
        
    }
}

function json(int $code, array $data): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
}

// Umami analyse

function get_umami_integrate_code() {
    if (isset($_SESSION['id']) && $_SESSION['umami_consent'] && false) { // Je ne veut pas activer le tracking de suite
        return '
            <script defer src="https://statistiques.nathanaelle.org/recorder.js" data-website-id="26a9472b-9f1b-48a8-bd07-f5fd798e4da2" data-domains="lostme.nathanaelle.org"></script>
            <script defer src="https://statistiques.nathanaelle.org/script.js" data-website-id="26a9472b-9f1b-48a8-bd07-f5fd798e4da2" data-domains="lostme.nathanaelle.org" data-distinct-id="' . $_SESSION['id'] . '"></script>
            <script>
                umami.identify(' . $_SESSION['id'] . ', {
                    username: "' . $_SESSION['username'] . '",
                });
            </script>';
    } else {
        return '
            <script defer src="https://statistiques.nathanaelle.org/recorder.js" data-website-id="26a9472b-9f1b-48a8-bd07-f5fd798e4da2" data-domains="lostme.nathanaelle.org"></script>
            <script defer src="https://statistiques.nathanaelle.org/script.js" data-website-id="26a9472b-9f1b-48a8-bd07-f5fd798e4da2" data-domains="lostme.nathanaelle.org"></script>';
    }
}

// Api auth
function apiAuth() {

    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if (!preg_match('/^LostMe\/\d+\.\d+/', $ua)) {
        $headers     = getallheaders();
        $auth        = $headers['Authorization'] ?? '';
        $providedKey = str_starts_with($auth, 'Bearer ') ? substr($auth, 7) : null;


        $stmt = $conn->prepare("SELECT id, username FROM users WHERE api_key = ? LIMIT 1");
        $stmt->bind_param("s", hash('sha256', $providedKey));
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            json(401, ['error' => 'Clé API invalide ou manquante']);
            exit;
        } else {
            return $user;
        }
    } else {
        return ['id' => 'app'];
    }
}

?>
