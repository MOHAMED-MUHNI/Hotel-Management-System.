<?php

require_once __DIR__ . '/includes/bootstrap.php';

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(180) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        phone VARCHAR(30) NULL,
        role ENUM("user", "admin") NOT NULL DEFAULT "user",
        status ENUM("active", "blocked") NOT NULL DEFAULT "active",
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_number VARCHAR(20) NOT NULL UNIQUE,
        room_type VARCHAR(80) NOT NULL,
        description TEXT NOT NULL,
        price_per_night DECIMAL(10,2) NOT NULL,
        max_guests INT NOT NULL,
        amenities TEXT NULL,
        image_url VARCHAR(255) NULL,
        is_available TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        room_id INT NOT NULL,
        check_in DATE NOT NULL,
        check_out DATE NOT NULL,
        guests INT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM("pending", "confirmed", "cancelled", "completed") NOT NULL DEFAULT "pending",
        notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        room_id INT NOT NULL,
        rating TINYINT NOT NULL,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_reviews_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
        CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$adminCheck = $pdo->query('SELECT COUNT(*) FROM users WHERE role = "admin"');
if ((int) $adminCheck->fetchColumn() === 0) {
    $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) VALUES (:name, :email, :password_hash, :role, :status)');
    $statement->execute([
        'name' => 'System Admin',
        'email' => 'admin@hotel.local',
        'password_hash' => password_hash('Admin@1234', PASSWORD_DEFAULT),
        'role' => 'admin',
        'status' => 'active',
    ]);
}

$roomCheck = $pdo->query('SELECT COUNT(*) FROM rooms');
if ((int) $roomCheck->fetchColumn() === 0) {
    $rooms = [
        ['101', 'Standard Room', 'Comfortable room for solo travelers or couples with essential amenities.', 2200, 2, 'Wi-Fi, AC, TV, room service', room_image('Standard Room')],
        ['102', 'Deluxe Room', 'Spacious room with better views and extra comfort for small families.', 3600, 3, 'Wi-Fi, AC, TV, minibar, room service', room_image('Deluxe Room')],
        ['201', 'Family Suite', 'Large suite with multiple beds and extra space for families.', 5200, 5, 'Wi-Fi, AC, TV, sofa, minibar, breakfast', room_image('Family Suite')],
        ['301', 'Executive Suite', 'Premium suite for business and luxury stays.', 7500, 4, 'Wi-Fi, AC, TV, lounge, minibar, breakfast', room_image('Executive Suite')],
    ];

    $statement = $pdo->prepare('INSERT INTO rooms (room_number, room_type, description, price_per_night, max_guests, amenities, image_url, is_available) VALUES (:room_number, :room_type, :description, :price_per_night, :max_guests, :amenities, :image_url, 1)');

    foreach ($rooms as $room) {
        $statement->execute([
            'room_number' => $room[0],
            'room_type' => $room[1],
            'description' => $room[2],
            'price_per_night' => $room[3],
            'max_guests' => $room[4],
            'amenities' => $room[5],
            'image_url' => $room[6],
        ]);
    }
}

echo '<!doctype html><html><head><meta charset="utf-8"><title>Setup Complete</title><link rel="stylesheet" href="' . e(site_path('assets/css/style.css')) . '"></head><body><div class="page-shell"><div class="panel"><h1>Setup complete</h1><p>The database tables and demo data are ready.</p><p><strong>Admin login:</strong> admin@hotel.local / Admin@1234</p><a class="button primary" href="' . e(site_path('index.php')) . '">Go to home</a></div></div></body></html>';
