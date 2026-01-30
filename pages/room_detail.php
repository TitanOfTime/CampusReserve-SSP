<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/get_rooms.php';

check_logged_in();
$user = get_logged_in_user();

// Get room ID from query parameter
$room_id = $_GET['id'] ?? null;

if (!$room_id) {
    header('Location: dashboard.php');
    exit;
}

$room = get_room_by_id($room_id);

if (!$room) {
    header('Location: dashboard.php?error=' . urlencode('Room not found'));
    exit;
}

// Check if user can book this room
$can_book = true;
$booking_message = '';

if ($room['type'] === 'Premium' && $user['is_premium'] == 0) {
    $can_book = false;
    $booking_message = 'This is a Premium room. Upgrade to Premium to book this space.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($room['name']) ?> - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="bg-gray-50">

    <!-- Mobile/Tablet Layout -->
    <div class="lg:hidden min-h-screen">
        <!-- Back Button -->
        <div class="sticky top-0 z-10 bg-white/90 backdrop-blur-sm px-4 py-3 flex items-center gap-3 border-b border-gray-200">
            <a href="dashboard.php" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h1 class="text-lg font-semibold text-gray-900">Room Details</h1>
        </div>

        <!-- Room Image -->
        <div class="relative">
            <img 
                src="<?= htmlspecialchars($room['image']) ?>" 
                alt="<?= htmlspecialchars($room['name']) ?>" 
                class="w-full h-64 object-cover"
            >
        </div>

        <!-- Room Info -->
        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($room['name']) ?></h2>
                <?php if ($room['type'] === 'Premium'): ?>
                    <span class="badge-premium">Premium</span>
                <?php endif; ?>
            </div>

            <p class="text-gray-600 mb-6">
                A private, fully soundproofed study pod designed for focused work and quiet study sessions. 
                Perfect for individual work, video calls, or deep concentration. This modern space features 
                excellent acoustics and a comfortable environment to maximize your productivity.
            </p>

            <!-- Amenities -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Amenities</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">WiFi</span>
                    </div>
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Power</span>
                    </div>
                    
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-700">Whiteboard</span>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <?php if ($can_book): ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="../api/book_room.php" method="POST" class="space-y-4">
                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                    
                    <h3 class="text-lg font-semibold text-gray-900">Select Time</h3>
                    
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                        <input 
                            type="datetime-local" 
                            id="start_time" 
                            name="start_time" 
                            required
                            min="<?= date('Y-m-d\TH:i') ?>"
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
                            class="input-field"
                        >
                    </div>
                    
                    <button type="submit" class="btn-primary w-full">
                        Confirm Booking
                    </button>
                </form>
            <?php else: ?>
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                    <?= htmlspecialchars($booking_message) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Desktop Layout -->
    <div class="hidden lg:flex min-h-screen">
        <!-- Sidebar (same as dashboard) -->
        <aside class="w-20 bg-white border-r border-gray-200 flex flex-col items-center py-8 space-y-8">
            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-lg">CR</span>
            </div>
            
            <nav class="flex-1 flex flex-col space-y-6">
                <a href="dashboard.php" class="nav-active p-3 rounded-xl">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                </a>
                
                <a href="my_bookings.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </a>
                
                <a href="profile.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
            </nav>

            <a href="../api/logout.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
            </a>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex">
            <!-- Left: Image -->
            <div class="w-1/2 relative">
                <img 
                    src="<?= htmlspecialchars($room['image']) ?>" 
                    alt="<?= htmlspecialchars($room['name']) ?>" 
                    class="absolute inset-0 w-full h-full object-cover"
                >
            </div>

            <!-- Right: Details -->
            <div class="w-1/2 p-12 overflow-y-auto">
                <a href="dashboard.php" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Dashboard
                </a>

                <div class="flex items-start justify-between mb-4">
                    <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($room['name']) ?></h1>
                    <?php if ($room['type'] === 'Premium'): ?>
                        <span class="badge-premium">Premium</span>
                    <?php endif; ?>
                </div>

                <p class="text-gray-600 mb-8 text-lg">
                    A premium soundproof study pod designed for focused work and private meetings. 
                    Features acoustic panels, ergonomic seating, and all the amenities you need for 
                    a productive session.
                </p>

                <!-- Amenities -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Amenities</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">High-Speed WiFi</span>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Power Outlets</span>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">27" Monitor</span>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Whiteboard</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <?php if ($can_book): ?>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                            <?= htmlspecialchars($_GET['error']) ?>
                        </div>
                    <?php endif; ?>

                    <form action="../api/book_room.php" method="POST" class="space-y-4">
                        <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                        
                        <h3 class="text-xl font-semibold text-gray-900">Select Time</h3>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                <input 
                                    type="datetime-local" 
                                    id="start_time" 
                                    name="start_time" 
                                    required
                                    min="<?= date('Y-m-d\TH:i') ?>"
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
                                    class="input-field"
                                >
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-primary w-full mt-6">
                            Confirm Booking
                        </button>
                    </form>
                <?php else: ?>
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                        <p class="font-semibold mb-1">Premium Access Required</p>
                        <p><?= htmlspecialchars($booking_message) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

</body>
</html>
