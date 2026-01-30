<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/booking_functions.php';

check_logged_in();
$user = get_logged_in_user();

$booking_id = $_GET['id'] ?? null;

if (!$booking_id) {
    header('Location: my_bookings.php');
    exit;
}

$booking = get_booking_by_id($booking_id, $user['id']);

if (!$booking) {
    header('Location: my_bookings.php?error=' . urlencode('Booking not found'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Back Button -->
        <a href="my_bookings.php" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to My Bookings
        </a>

        <!-- Edit Form Card -->
        <div class="card p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Booking</h1>

            <!-- Room Info -->
            <div class="flex items-center gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                <img 
                    src="<?= htmlspecialchars($booking['room_image']) ?>" 
                    alt="<?= htmlspecialchars($booking['room_name']) ?>" 
                    class="w-16 h-16 rounded-lg object-cover"
                >
                <div>
                    <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($booking['room_name']) ?></h3>
                    <?php if ($booking['room_type'] === 'Premium'): ?>
                        <span class="badge-premium text-xs mt-1">Premium</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <!-- Current Booking Info -->
            <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6">
                <p class="text-sm font-medium text-blue-900 mb-1">Current Booking</p>
                <p class="text-blue-700">
                    <?= date('l, F j, Y', strtotime($booking['start_time'])) ?><br>
                    <?= date('g:i A', strtotime($booking['start_time'])) ?> - <?= date('g:i A', strtotime($booking['end_time'])) ?>
                </p>
            </div>

            <!-- Edit Form -->
            <form action="../api/update_booking_process.php" method="POST" class="space-y-4">
                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                
                <h3 class="text-lg font-semibold text-gray-900">New Time</h3>
                
                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                    <input 
                        type="datetime-local" 
                        id="start_time" 
                        name="start_time" 
                        required
                        min="<?= date('Y-m-d\TH:i') ?>"
                        value="<?= date('Y-m-d\TH:i', strtotime($booking['start_time'])) ?>"
                        class="input-field"
                    >
                </div>
                
                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                    <input 
                        type="datetime-local" 
                        id="end_time" 
                        name="end_time" 
                        required
                        min="<?= date('Y-m-d\TH:i') ?>"
                        value="<?= date('Y-m-d\TH:i', strtotime($booking['end_time'])) ?>"
                        class="input-field"
                    >
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1">
                        Update Booking
                    </button>
                    <a href="my_bookings.php" class="btn-secondary flex-1 text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
