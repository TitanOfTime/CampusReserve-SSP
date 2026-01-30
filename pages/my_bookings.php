<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/booking_functions.php';

check_logged_in();
$user = get_logged_in_user();
$bookings = get_user_bookings($user['id']);

// Separate into upcoming and past bookings
$now = time();
$upcoming_bookings = array_filter($bookings, function($booking) use ($now) {
    return strtotime($booking['end_time']) >= $now;
});
$past_bookings = array_filter($bookings, function($booking) use ($now) {
    return strtotime($booking['end_time']) < $now;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="bg-gray-50">

    <!-- Mobile/Tablet Layout -->
    <div class="lg:hidden min-h-screen pb-20">
        <!-- Header -->
        <header class="bg-white px-6 py-4 sticky top-0 z-10 shadow-sm">
            <h1 class="text-xl font-bold text-gray-900">My Bookings</h1>
        </header>

        <!-- Messages -->
        <div class="px-6 pt-4">
            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bookings -->
        <div class="px-6 py-6">
            <?php if (empty($upcoming_bookings) && empty($past_bookings)): ?>
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-600 mb-4">No bookings yet</p>
                    <a href="dashboard.php" class="btn-primary inline-block">Browse Rooms</a>
                </div>
            <?php else: ?>
                <!-- Upcoming Bookings -->
                <?php if (!empty($upcoming_bookings)): ?>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Upcoming</h2>
                    <div class="space-y-4 mb-8">
                        <?php foreach ($upcoming_bookings as $booking): ?>
                            <div class="card p-4">
                                <div class="flex gap-4">
                                    <img 
                                        src="<?= htmlspecialchars($booking['room_image']) ?>" 
                                        alt="<?= htmlspecialchars($booking['room_name']) ?>" 
                                        class="w-20 h-20 rounded-lg object-cover"
                                    >
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($booking['room_name']) ?></h3>
                                        <?php if ($booking['room_type'] === 'Premium'): ?>
                                            <span class="badge-premium text-xs mt-1">Premium</span>
                                        <?php endif; ?>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <?= date('M j, Y g:i A', strtotime($booking['start_time'])) ?>
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            to <?= date('g:i A', strtotime($booking['end_time'])) ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex gap-2 mt-4">
                                    <a href="edit_booking.php?id=<?= $booking['id'] ?>" class="btn-secondary flex-1 text-center text-sm">
                                        Edit
                                    </a>
                                    <form action="../api/cancel_booking.php" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-semibold py-2 px-4 rounded-lg border border-red-200 transition-colors duration-200 text-sm">
                                            Cancel
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Past Bookings -->
                <?php if (!empty($past_bookings)): ?>
                    <h2 class="text-lg font-semibold text-gray-600 mb-4">Past</h2>
                    <div class="space-y-4">
                        <?php foreach ($past_bookings as $booking): ?>
                            <div class="card p-4 opacity-60">
                                <div class="flex gap-4">
                                    <img 
                                        src="<?= htmlspecialchars($booking['room_image']) ?>" 
                                        alt="<?= htmlspecialchars($booking['room_name']) ?>" 
                                        class="w-20 h-20 rounded-lg object-cover grayscale"
                                    >
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($booking['room_name']) ?></h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <?= date('M j, Y g:i A', strtotime($booking['start_time'])) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Bottom Navigation -->
        <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-3">
            <div class="flex justify-around items-center">
                <a href="dashboard.php" class="nav-inactive flex flex-col items-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="text-xs mt-1">Home</span>
                </a>
                
                <a href="my_bookings.php" class="nav-active flex flex-col items-center">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-xs mt-1">Bookings</span>
                </a>
                
                <a href="profile.php" class="nav-inactive flex flex-col items-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-xs mt-1">Profile</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Desktop Layout -->
    <div class="hidden lg:flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-20 bg-white border-r border-gray-200 flex flex-col items-center py-8 space-y-8">
            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-lg">CR</span>
            </div>
            
            <nav class="flex-1 flex flex-col space-y-6">
                <a href="dashboard.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </a>
                
                <a href="my_bookings.php" class="nav-active p-3 rounded-xl bg-blue-50">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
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
        <main class="flex-1 p-12 overflow-y-auto">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl font-bold text-gray-900 mb-8">My Bookings</h1>

                <!-- Messages -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <?= htmlspecialchars($_GET['success']) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($upcoming_bookings) && empty($past_bookings)): ?>
                    <div class="text-center py-16">
                        <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h2 class="text-2xl font-semibold text-gray-700 mb-2">No bookings yet</h2>
                        <p class="text-gray-600 mb-6">Start by booking your perfect study spot</p>
                        <a href="dashboard.php" class="btn-primary inline-block">Browse Rooms</a>
                    </div>
                <?php else: ?>
                    <!-- Upcoming Bookings -->
                    <?php if (!empty($upcoming_bookings)): ?>
                        <div class="mb-12">
                            <h2 class="text-2xl font-semibold text-gray-900 mb-6">Upcoming Bookings</h2>
                            <div class="space-y-4">
                                <?php foreach ($upcoming_bookings as $booking): ?>
                                    <div class="card p-6">
                                        <div class="flex items-center gap-6">
                                            <img 
                                                src="<?= htmlspecialchars($booking['room_image']) ?>" 
                                                alt="<?= htmlspecialchars($booking['room_name']) ?>" 
                                                class="w-32 h-32 rounded-xl object-cover"
                                            >
                                            <div class="flex-1">
                                                <div class="flex items-start justify-between mb-2">
                                                    <h3 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($booking['room_name']) ?></h3>
                                                    <?php if ($booking['room_type'] === 'Premium'): ?>
                                                        <span class="badge-premium">Premium</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <span><?= date('l, F j, Y', strtotime($booking['start_time'])) ?></span>
                                                </div>
                                                <div class="flex items-center gap-2 text-gray-600">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span><?= date('g:i A', strtotime($booking['start_time'])) ?> - <?= date('g:i A', strtotime($booking['end_time'])) ?></span>
                                                </div>
                                            </div>
                                            <div class="flex flex-col gap-2">
                                                <a href="edit_booking.php?id=<?= $booking['id'] ?>" class="btn-secondary text-center">
                                                    Edit Time
                                                </a>
                                                <form action="../api/cancel_booking.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-semibold py-2 px-4 rounded-lg border border-red-200 transition-colors duration-200">
                                                        Cancel Booking
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Past Bookings -->
                    <?php if (!empty($past_bookings)): ?>
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-600 mb-6">Past Bookings</h2>
                            <div class="space-y-4">
                                <?php foreach ($past_bookings as $booking): ?>
                                    <div class="card p-6 opacity-50">
                                        <div class="flex items-center gap-6">
                                            <img 
                                                src="<?= htmlspecialchars($booking['room_image']) ?>" 
                                                alt="<?= htmlspecialchars($booking['room_name']) ?>" 
                                                class="w-24 h-24 rounded-xl object-cover grayscale"
                                            >
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-1"><?= htmlspecialchars($booking['room_name']) ?></h3>
                                                <p class="text-gray-600"><?= date('l, F j, Y • g:i A', strtotime($booking['start_time'])) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

</body>
</html>
