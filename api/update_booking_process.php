<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/booking_functions.php';

check_logged_in();
$user = get_logged_in_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'] ?? null;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    
    if (!$booking_id || !$start_time || !$end_time) {
        header('Location: ../pages/my_bookings.php?error=' . urlencode('All fields are required'));
        exit;
    }
    
    $result = update_booking($booking_id, $user['id'], $start_time, $end_time);
    
    if ($result['success']) {
        header('Location: ../pages/my_bookings.php?success=' . urlencode('Booking updated successfully'));
        exit;
    } else {
        header('Location: ../pages/edit_booking.php?id=' . $booking_id . '&error=' . urlencode($result['message']));
        exit;
    }
} else {
    header('Location: ../pages/my_bookings.php');
    exit;
}
?>
