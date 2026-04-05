<?php

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$budget = (float) ($_POST['budget'] ?? $_GET['budget'] ?? 0);
$guests = (int) ($_POST['guests'] ?? $_GET['guests'] ?? 1);
$preferredAmenitiesInput = $_POST['preferred_amenities'] ?? $_GET['preferred_amenities'] ?? [];

if (is_string($preferredAmenitiesInput)) {
    $preferredAmenities = array_filter(array_map('trim', explode(',', $preferredAmenitiesInput)), static fn(string $item): bool => $item !== '');
} elseif (is_array($preferredAmenitiesInput)) {
    $preferredAmenities = array_values(array_filter(array_map(static fn($item): string => trim((string) $item), $preferredAmenitiesInput), static fn(string $item): bool => $item !== ''));
} else {
    $preferredAmenities = [];
}

if ($budget <= 0 || $guests <= 0) {
    http_response_code(422);
    echo json_encode([
        'rooms' => [],
        'error' => 'Budget and guests must be valid positive values.',
    ]);
    exit;
}

$rooms = recommend_rooms(pdo(), $budget, $guests, $preferredAmenities, 4);

$payload = array_map(static function (array $room): array {
    return [
        'id' => (int) $room['id'],
        'room_type' => $room['room_type'],
        'description' => $room['description'],
        'price_per_night' => money($room['price_per_night']),
        'max_guests' => (int) $room['max_guests'],
        'image_url' => $room['image_url'] ?: room_image($room['room_type']),
        'score' => $room['score'],
        'reason' => $room['reason'],
    ];
}, $rooms);

echo json_encode([
    'rooms' => $payload,
]);
