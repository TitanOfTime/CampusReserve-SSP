<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/booking_functions.php';

check_logged_in();
$user = get_logged_in_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'] ?? null;
    
    if (!$booking_id) {
        header('Location: ../pages/my_bookings.php?error=' . urlencode('Invalid booking'));
        exit;
    }
    
    $result = delete_booking($booking_id, $user['id']);
    
    if ($result['success']) {
        header('Location: ../pages/my_bookings.php?success=' . urlencode('Booking cancelled successfully'));
        exit;
    } else {
        header('Location: ../pages/my_bookings.php?error=' . urlencode($result['message']));
        exit;
    }
} else {
    header('Location: ../pages/my_bookings.php');
    exit;
}
?>
