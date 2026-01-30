<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/booking_functions.php';

check_logged_in();
$user = get_logged_in_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'] ?? null;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    
    if (!$room_id || !$start_time || !$end_time) {
        header('Location: ../pages/room_detail.php?id=' . $room_id . '&error=' . urlencode('All fields are required'));
        exit;
    }
    
    // Create booking
    $result = create_booking($user['id'], $room_id, $start_time, $end_time);
    
    if ($result['success']) {
        header('Location: ../pages/my_bookings.php?success=' . urlencode('Booking confirmed successfully!'));
        exit;
    } else {
        header('Location: ../pages/room_detail.php?id=' . $room_id . '&error=' . urlencode($result['message']));
        exit;
    }
} else {
    header('Location: ../pages/dashboard.php');
    exit;
}
?>
