<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$roomId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$room = [
    'room_number' => '',
    'room_type' => '',
    'description' => '',
    'price_per_night' => '',
    'max_guests' => 1,
    'amenities' => '',
    'image_url' => '',
    'is_available' => 1,
];

if ($roomId > 0) {
    $statement = pdo()->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $roomId]);
    $existingRoom = $statement->fetch();

    if ($existingRoom) {
        $room = $existingRoom;
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $room['room_number'] = trim($_POST['room_number'] ?? '');
    $room['room_type'] = trim($_POST['room_type'] ?? '');
    $room['description'] = trim($_POST['description'] ?? '');
    $room['price_per_night'] = (float) ($_POST['price_per_night'] ?? 0);
    $room['max_guests'] = (int) ($_POST['max_guests'] ?? 1);
    $room['amenities'] = trim($_POST['amenities'] ?? '');
    $room['image_url'] = trim($_POST['image_url'] ?? '');
    $room['is_available'] = isset($_POST['is_available']) ? 1 : 0;

    foreach (['room_number', 'room_type', 'description'] as $field) {
        if ($room[$field] === '') {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
    }

    if ($room['price_per_night'] <= 0) {
        $errors[] = 'Price must be greater than zero.';
    }

    if ($room['max_guests'] <= 0) {
        $errors[] = 'Max guests must be greater than zero.';
    }

    if (!$errors) {
        if ($roomId > 0) {
            $statement = pdo()->prepare('UPDATE rooms SET room_number = :room_number, room_type = :room_type, description = :description, price_per_night = :price_per_night, max_guests = :max_guests, amenities = :amenities, image_url = :image_url, is_available = :is_available WHERE id = :id');
            $statement->execute([
                'room_number' => $room['room_number'],
                'room_type' => $room['room_type'],
                'description' => $room['description'],
                'price_per_night' => $room['price_per_night'],
                'max_guests' => $room['max_guests'],
                'amenities' => $room['amenities'],
                'image_url' => $room['image_url'],
                'is_available' => $room['is_available'],
                'id' => $roomId,
            ]);
            flash_set('success', 'Room updated successfully.');
        } else {
            $statement = pdo()->prepare('INSERT INTO rooms (room_number, room_type, description, price_per_night, max_guests, amenities, image_url, is_available) VALUES (:room_number, :room_type, :description, :price_per_night, :max_guests, :amenities, :image_url, :is_available)');
            $statement->execute([
                'room_number' => $room['room_number'],
                'room_type' => $room['room_type'],
                'description' => $room['description'],
                'price_per_night' => $room['price_per_night'],
                'max_guests' => $room['max_guests'],
                'amenities' => $room['amenities'],
                'image_url' => $room['image_url'],
                'is_available' => $room['is_available'],
            ]);
            flash_set('success', 'Room added successfully.');
        }

        redirect('rooms.php');
    }
}

$pageTitle = ($roomId > 0 ? 'Edit Room' : 'Add Room') . ' | ' . app_config('app_name');
require __DIR__ . '/../includes/header.php';
?>

<section class="panel">
    <h1 class="section-title"><?php echo $roomId > 0 ? 'Edit room' : 'Add room'; ?></h1>
    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?php echo e($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($roomId); ?>">
        <div class="split">
            <input type="text" name="room_number" placeholder="Room number" value="<?php echo e($room['room_number']); ?>" required>
            <input type="text" name="room_type" placeholder="Room type" value="<?php echo e($room['room_type']); ?>" required>
        </div>
        <textarea name="description" placeholder="Description" required><?php echo e($room['description']); ?></textarea>
        <div class="split">
            <input type="number" name="price_per_night" placeholder="Price per night" value="<?php echo e($room['price_per_night']); ?>" min="1" step="0.01" required>
            <input type="number" name="max_guests" placeholder="Max guests" value="<?php echo e($room['max_guests']); ?>" min="1" required>
        </div>
        <input type="text" name="amenities" placeholder="Amenities" value="<?php echo e($room['amenities']); ?>">
        <input type="url" name="image_url" placeholder="Image URL" value="<?php echo e($room['image_url']); ?>">
        <label class="pill" style="width:max-content;">
            <input type="checkbox" name="is_available" <?php echo $room['is_available'] ? 'checked' : ''; ?>>
            Available
        </label>
        <button class="button primary" type="submit">Save room</button>
    </form>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
