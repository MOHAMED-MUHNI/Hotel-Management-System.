<?php

require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');

function reviews_response(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

function parse_reviews_payload(): array
{
    $body = json_decode((string) file_get_contents('php://input'), true);

    if (is_array($body) && $body !== []) {
        return $body;
    }

    return $_POST;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $roomId = (int) ($_GET['room_id'] ?? 0);
    $limit = (int) ($_GET['limit'] ?? 10);
    $limit = max(1, min(30, $limit));

    if ($roomId <= 0) {
        reviews_response(422, ['error' => 'room_id is required']);
    }

    $statement = pdo()->prepare(
        'SELECT rv.id, rv.room_id, rv.user_id, rv.rating, rv.comment, rv.created_at, u.name AS user_name
         FROM reviews rv
         INNER JOIN users u ON u.id = rv.user_id
         WHERE rv.room_id = :room_id
         ORDER BY rv.created_at DESC
         LIMIT :limit'
    );
    $statement->bindValue(':room_id', $roomId, PDO::PARAM_INT);
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();

    reviews_response(200, ['reviews' => $statement->fetchAll()]);
}

if ($method === 'POST') {
    if (!is_logged_in()) {
        reviews_response(401, ['error' => 'Please log in to submit a review.']);
    }

    $payload = parse_reviews_payload();
    $roomId = (int) ($payload['room_id'] ?? 0);
    $rating = (int) ($payload['rating'] ?? 0);
    $comment = trim((string) ($payload['comment'] ?? ''));

    if ($roomId <= 0) {
        reviews_response(422, ['error' => 'room_id is required']);
    }

    if ($rating < 1 || $rating > 5) {
        reviews_response(422, ['error' => 'Rating must be between 1 and 5']);
    }

    if ($comment === '' || mb_strlen($comment) < 5 || mb_strlen($comment) > 500) {
        reviews_response(422, ['error' => 'Comment length must be between 5 and 500 characters']);
    }

    $roomCheck = pdo()->prepare('SELECT id FROM rooms WHERE id = :id LIMIT 1');
    $roomCheck->execute(['id' => $roomId]);

    if (!$roomCheck->fetch()) {
        reviews_response(404, ['error' => 'Room not found']);
    }

    $insert = pdo()->prepare('INSERT INTO reviews (user_id, room_id, rating, comment) VALUES (:user_id, :room_id, :rating, :comment)');
    $insert->execute([
        'user_id' => current_user()['id'],
        'room_id' => $roomId,
        'rating' => $rating,
        'comment' => $comment,
    ]);

    $fetch = pdo()->prepare(
        'SELECT rv.id, rv.room_id, rv.user_id, rv.rating, rv.comment, rv.created_at, u.name AS user_name
         FROM reviews rv
         INNER JOIN users u ON u.id = rv.user_id
         WHERE rv.id = :id
         LIMIT 1'
    );
    $fetch->execute(['id' => (int) pdo()->lastInsertId()]);

    reviews_response(201, ['review' => $fetch->fetch()]);
}

reviews_response(405, ['error' => 'Method not allowed']);
