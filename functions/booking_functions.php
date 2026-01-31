<?php
/**
 * Booking Management Functions
 */

require_once __DIR__ . '/../resources/db.php';

/**
 * Create a new booking with validation
 */
function create_booking($user_id, $room_id, $start_time, $end_time) {
    global $pdo;
    
    try {
        // Get room details
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$room_id]);
        $room = $stmt->fetch();
        
        if (!$room) {
            return ['success' => false, 'message' => 'Room not found'];
        }
        
        // Get user details  
        $stmt = $pdo->prepare("SELECT is_premium FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        // Check premium access for premium rooms
        if ($room['type'] === 'Premium' && $user['is_premium'] == 0) {
            return ['success' => false, 'message' => 'Premium membership required to book this room'];
        }
        
        // Validate time
        if (strtotime($start_time) >= strtotime($end_time)) {
            return ['success' => false, 'message' => 'End time must be after start time'];
        }
        
        if (strtotime($start_time) < time()) {
            return ['success' => false, 'message' => 'Cannot book in the past'];
        }
        
        // Same day validation
        if (date('Y-m-d', strtotime($start_time)) !== date('Y-m-d', strtotime($end_time))) {
            return ['success' => false, 'message' => 'Booking must start and end on the same day'];
        }
        
        // Max 1 week in advance
        $max_advance = strtotime('+1 week');
        if (strtotime($start_time) > $max_advance) {
            return ['success' => false, 'message' => 'Bookings can only be made up to 1 week in advance'];
        }
        
        // Max 6 hours duration
        $duration_hours = (strtotime($end_time) - strtotime($start_time)) / 3600;
        if ($duration_hours > 6) {
            return ['success' => false, 'message' => 'Maximum booking duration is 6 hours'];
        }
        
        // Min 30 minutes duration
        if ($duration_hours < 0.5) {
            return ['success' => false, 'message' => 'Minimum booking duration is 30 minutes'];
        }
        
        // Check for double-booking (overlapping time slots)
        $stmt = $pdo->prepare("
            SELECT * FROM bookings 
            WHERE room_id = ? 
            AND (
                (start_time <= ? AND end_time > ?)
                OR (start_time < ? AND end_time >= ?)
                OR (start_time >= ? AND end_time <= ?)
            )
        ");
        $stmt->execute([
            $room_id,
            $start_time, $start_time,
            $end_time, $end_time,
            $start_time, $end_time
        ]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'This time slot is already booked'];
        }
        
        // Create booking
        $stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, room_id, start_time, end_time) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $room_id, $start_time, $end_time]);
        
        return ['success' => true, 'booking_id' => $pdo->lastInsertId()];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Booking failed: ' . $e->getMessage()];
    }
}

/**
 * Get all bookings for a user
 */
function get_user_bookings($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT bookings.*, 
                   rooms.name as room_name, 
                   rooms.image as room_image,
                   rooms.type as room_type
            FROM bookings 
            JOIN rooms ON bookings.room_id = rooms.id
            WHERE bookings.user_id = ?
            ORDER BY bookings.start_time DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get single booking by ID
 */
function get_booking_by_id($booking_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT bookings.*, 
                   rooms.name as room_name, 
                   rooms.image as room_image,
                   rooms.type as room_type
            FROM bookings 
            JOIN rooms ON bookings.room_id = rooms.id
            WHERE bookings.id = ? AND bookings.user_id = ?
        ");
        $stmt->execute([$booking_id, $user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Update booking time
 */
function update_booking($booking_id, $user_id, $start_time, $end_time) {
    global $pdo;
    
    try {
        // Get booking details
        $booking = get_booking_by_id($booking_id, $user_id);
        
        if (!$booking) {
            return ['success' => false, 'message' => 'Booking not found'];
        }
        
        // Validate time
        if (strtotime($start_time) >= strtotime($end_time)) {
            return ['success' => false, 'message' => 'End time must be after start time'];
        }
        
        if (strtotime($start_time) < time()) {
            return ['success' => false, 'message' => 'Cannot book in the past'];
        }
        
        // Same day validation
        if (date('Y-m-d', strtotime($start_time)) !== date('Y-m-d', strtotime($end_time))) {
            return ['success' => false, 'message' => 'Booking must start and end on the same day'];
        }
        
        // Max 1 week in advance
        $max_advance = strtotime('+1 week');
        if (strtotime($start_time) > $max_advance) {
            return ['success' => false, 'message' => 'Bookings can only be made up to 1 week in advance'];
        }
        
        // Max 6 hours duration
        $duration_hours = (strtotime($end_time) - strtotime($start_time)) / 3600;
        if ($duration_hours > 6) {
            return ['success' => false, 'message' => 'Maximum booking duration is 6 hours'];
        }
        
        // Min 30 minutes duration
        if ($duration_hours < 0.5) {
            return ['success' => false, 'message' => 'Minimum booking duration is 30 minutes'];
        }
        
        // Check for double-booking (excluding current booking)
        $stmt = $pdo->prepare("
            SELECT * FROM bookings 
            WHERE room_id = ? 
            AND id != ?
            AND (
                (start_time <= ? AND end_time > ?)
                OR (start_time < ? AND end_time >= ?)
                OR (start_time >= ? AND end_time <= ?)
            )
        ");
        $stmt->execute([
            $booking['room_id'],
            $booking_id,
            $start_time, $start_time,
            $end_time, $end_time,
            $start_time, $end_time
        ]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'This time slot is already booked'];
        }
        
        // Update booking
        $stmt = $pdo->prepare("
            UPDATE bookings 
            SET start_time = ?, end_time = ? 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$start_time, $end_time, $booking_id, $user_id]);
        
        return ['success' => true];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

/**
 * Delete booking
 */
function delete_booking($booking_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
        $stmt->execute([$booking_id, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true];
        } else {
            return ['success' => false, 'message' => 'Booking not found'];
        }
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
    }
}
?>
