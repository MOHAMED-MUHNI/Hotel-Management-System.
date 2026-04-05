<?php

function app_config(?string $key = null)
{
    global $config;

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? null;
}

function site_path(string $path = ''): string
{
    $scriptDir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $prefix = basename($scriptDir) === 'admin' ? '../' : '';

    return $prefix . $path;
}

function pdo(): PDO
{
    global $pdo;

    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return is_logged_in() && (current_user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('warning', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        flash_set('warning', 'Admin access required.');
        redirect('admin/login.php');
    }
}

function money(float|int|string $value): string
{
    return '₹' . number_format((float) $value, 2);
}

function room_image(string $roomType): string
{
    $type = strtolower($roomType);

    if (str_contains($type, 'suite')) {
        return 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80';
    }

    if (str_contains($type, 'family')) {
        return 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80';
    }

    return 'https://images.unsplash.com/photo-1501117716987-c8e1ecb2107d?auto=format&fit=crop&w=1200&q=80';
}

function calculate_booking_total(float $pricePerNight, string $checkIn, string $checkOut): float
{
    $start = new DateTime($checkIn);
    $end = new DateTime($checkOut);
    $days = max(1, (int) $start->diff($end)->format('%a'));

    return $days * $pricePerNight;
}

function room_is_available(PDO $pdo, int $roomId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM bookings WHERE room_id = :room_id AND status IN ("pending", "confirmed") AND NOT (check_out <= :check_in OR check_in >= :check_out)';

    if ($excludeBookingId !== null) {
        $sql .= ' AND id <> :exclude_id';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':room_id', $roomId, PDO::PARAM_INT);
    $stmt->bindValue(':check_in', $checkIn);
    $stmt->bindValue(':check_out', $checkOut);

    if ($excludeBookingId !== null) {
        $stmt->bindValue(':exclude_id', $excludeBookingId, PDO::PARAM_INT);
    }

    $stmt->execute();

    return (int) $stmt->fetchColumn() === 0;
}

function normalize_preferred_amenities(array $preferredAmenities): array
{
    $normalized = [];

    foreach ($preferredAmenities as $amenity) {
        $value = strtolower(trim((string) $amenity));

        if ($value !== '') {
            $normalized[$value] = true;
        }
    }

    return array_keys($normalized);
}

function recommend_rooms(PDO $pdo, float $budget, int $guests, array $preferred_amenities = [], int $limit = 4): array
{
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE is_available = 1 ORDER BY price_per_night ASC, max_guests DESC');
    $stmt->execute();
    $rooms = $stmt->fetchAll();
    $normalizedAmenities = normalize_preferred_amenities($preferred_amenities);

    foreach ($rooms as &$room) {
        $price = (float) $room['price_per_night'];
        $capacity = (int) $room['max_guests'];
        $amenities = strtolower((string) ($room['amenities'] ?? ''));
        $score = 0;
        $reasons = [];

        if ($price <= $budget) {
            $score += 60;
            $reasons[] = 'Fits within budget';
        } else {
            $score += max(0, 40 - min(40, ($price - $budget) / max($budget, 1) * 40));
            $reasons[] = 'Slightly above budget';
        }

        if ($capacity >= $guests) {
            $score += 40;
            $reasons[] = 'Suitable for guest count';
        } else {
            $score += max(0, 20 - (($guests - $capacity) * 10));
            $reasons[] = 'Lower capacity than requested';
        }

        $matchedAmenities = 0;

        foreach ($normalizedAmenities as $preferredAmenity) {
            if (str_contains($amenities, $preferredAmenity)) {
                $matchedAmenities++;
            }
        }

        if ($matchedAmenities > 0) {
            $score += ($matchedAmenities * 20);
            $reasons[] = 'Matches ' . $matchedAmenities . ' preferred amenities';
        }

        $room['score'] = round($score, 1);
        $room['reason'] = implode(', ', $reasons);
    }

    usort($rooms, static function (array $left, array $right): int {
        return $right['score'] <=> $left['score'];
    });

    return array_slice($rooms, 0, $limit);
}
