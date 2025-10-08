<?php
$token = getenv('8279590866:AAGIP01JDgJw7XSScixpgYp2IRCeyQPBVLI');
$chat_id = getenv('-4977056930');
$text = isset($_GET['text']) ? $_GET['text'] : 'Hello from your new Vercel bot!';

if (!$token || !$chat_id) {
    http_response_code(500);
    echo "❌ Missing BOT_TOKEN or CHAT_ID environment variables.";
    exit;
}

$url = "https://api.telegram.org/bot$token/sendMessage";
$data = ['chat_id' => $chat_id, 'text' => $text];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    echo "❌ cURL Error: $error";
} else {
    echo "✅ Telegram API Response: $response";
}
?>
