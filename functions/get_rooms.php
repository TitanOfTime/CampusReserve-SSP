<?php
/**
 * Room Management Functions
 */

require_once __DIR__ . '/../resources/db.php';

/**
 * Get all rooms
 */
function get_all_rooms() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SELECT * FROM rooms ORDER BY name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get single room by ID
 */
function get_room_by_id($room_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$room_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}
?>
