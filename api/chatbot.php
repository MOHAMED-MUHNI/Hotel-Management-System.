<?php

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

/**
 * Standardized JSON response helper for the chatbot
 */
function chatbot_response(int $statusCode, string $reply): never
{
    http_response_code($statusCode);
    echo json_encode(['reply' => $reply]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    chatbot_response(405, 'Please send your question with a POST request.');
}

// Get JSON payload
$payload = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$message = trim((string) ($payload['message'] ?? ''));

// Basic validation
if ($message === '') {
    chatbot_response(422, 'Please type your question so I can help you.');
}

// Limit input length for safety
$message = mb_substr($message, 0, 1500);

// --- NEW/ENHANCED: Real-time Room Context ---
// We fetch the current available rooms so the AI can provide accurate, live booking help.
try {
    $stmt = pdo()->query('SELECT id, room_type, price_per_night, max_guests, description FROM rooms WHERE is_available = 1');
    $availableRooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Database error in chatbot context: ' . $e->getMessage());
    $availableRooms = [];
}

// Format the room context for the AI
$roomContext = "The following rooms are CURRENTLY AVAILABLE for booking:\n";
foreach ($availableRooms as $room) {
    $roomContext .= sprintf(
        "- [%d] %s: %s per night. Max %d guests. %s\n",
        $room['id'],
        $room['room_type'],
        money($room['price_per_night']),
        $room['max_guests'],
        $room['description']
    );
}

// --- AI Configuration ---
$apiKey = (string) (app_config('openrouter_api_key') ?: getenv('OPENROUTER_API_KEY'));
$model  = (string) (app_config('openrouter_model')   ?: 'openai/gpt-oss-120b:free');

if ($apiKey === '') {
    chatbot_response(200, 'The AI assistant is not yet connected to OpenRouter. Please provide a valid API key.');
}

// Enhanced System Prompt with "Booking Protocol" & Table formatting
$systemPrompt = "You are a helpful, professional hotel management assistant for Grand Vista Hotel. 
You have REAl-Time access to current room availability. 

AVAILABILITY DATA:
$roomContext

FORMATTING RULES:
1. Always use Markdown Tables for lists of data (like rooms or pricing) to ensure they are easy to read.
2. Be concise, polite, and practical. 
3. If a user asks for recommendations, use the data above to help them.
4. CONVERSATIONAL BOOKING PROTOCOL: If you recommend a specific room to book or the user expresses intent to book a specific room, you MUST append the exact marker [BOOK:ID] (where ID is the room number in brackets) to the very end of your response. 
5. Example: 'The Luxury Suite matches your needs perfectly. [BOOK:1]' ";

// OpenAI compatible payload for OpenRouter
$requestBody = [
    'model' => $model,
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $message],
    ],
    'temperature' => 0.4,
    'max_tokens' => 500
];

$url = 'https://openrouter.ai/api/v1/chat/completions';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: http://localhost/project2/', 
        'X-Title: Grand Vista Hotel'
    ],
    CURLOPT_POSTFIELDS => json_encode($requestBody),
    CURLOPT_TIMEOUT => 40, // Increased for deep reasoning models
    CURLOPT_CONNECTTIMEOUT => 10,
]);

$apiResponse = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($apiResponse === false || $curlError !== '') {
    error_log('OpenRouter cURL error: ' . $curlError);
    chatbot_response(200, 'I am temporarily disconnected from my logic core. Please try again in 5-10 seconds.');
}

$decoded = json_decode($apiResponse, true);

if (!is_array($decoded) || $httpCode >= 400) {
    error_log('OpenRouter API error. HTTP: ' . $httpCode . ' Response: ' . $apiResponse);
    chatbot_response(200, 'I encountered an error while processing your request. Please try again shortly.');
}

// Extract reply and handle reasoning formatting if needed
$reply = trim((string) ($decoded['choices'][0]['message']['content'] ?? ''));

if ($reply === '') {
    error_log('OpenRouter empty response payload: ' . $apiResponse);
    chatbot_response(200, 'I could not generate a response right now. Please try rephrasing your question.');
}

chatbot_response(200, $reply);
