<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/get_rooms.php';

check_logged_in();
$user = get_logged_in_user();
$rooms = get_all_rooms();

// Determine greeting based on time
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="bg-gray-50">

    <!-- Mobile/Tablet Layout -->
    <div class="lg:hidden min-h-screen pb-20">
        <!-- Header -->
        <header class="bg-white px-6 py-4 flex items-center justify-between sticky top-0 z-10 shadow-sm">
            <h1 class="text-xl font-bold text-gray-900"><?= $greeting ?>, <?= htmlspecialchars($user['name']) ?></h1>
            <button onclick="window.location.href='my_bookings.php'" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </header>

        <!-- Rooms List -->
        <div class="px-6 py-6">
            <h2 class="text-lg font-semibold text-gray-600 mb-4">Study Spots</h2>
            
            <div class="space-y-4">
                <?php foreach ($rooms as $room): ?>
                    <a href="room_detail.php?id=<?= $room['id'] ?>" class="card flex items-center p-4 gap-4 block hover:shadow-lg transition-shadow">
                        <img 
                            src="<?= htmlspecialchars($room['image']) ?>" 
                            alt="<?= htmlspecialchars($room['name']) ?>" 
                            class="w-20 h-20 rounded-xl object-cover"
                        >
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($room['name']) ?></h3>
                            <?php if ($room['type'] === 'Premium'): ?>
                                <span class="badge-premium text-xs mt-1">Premium</span>
                            <?php endif; ?>
                        </div>
                        <span class="badge-available">Available</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-3">
            <div class="flex justify-around items-center">
                <!-- Home -->
                <a href="dashboard.php" class="nav-active flex flex-col items-center">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    <span class="text-xs mt-1">Home</span>
                </a>
                
                <!-- Bookings -->
                <a href="my_bookings.php" class="nav-inactive flex flex-col items-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-xs mt-1">Bookings</span>
                </a>
                
                <!-- Profile -->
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
            <!-- Logo -->
            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-lg">CR</span>
            </div>
            
            <!-- Navigation -->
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

            <!-- Settings -->
            <a href="../api/logout.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
            </a>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-12 overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="mb-10">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Find Your Study Spot</h1>
                    <p class="text-gray-600 text-lg">Reserve a space that matches your needs</p>
                </div>

                <!-- Rooms Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach ($rooms as $room): ?>
                        <div class="card overflow-hidden group">
                            <img 
                                src="<?= htmlspecialchars($room['image']) ?>" 
                                alt="<?= htmlspecialchars($room['name']) ?>" 
                                class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300"
                            >
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1"><?= htmlspecialchars($room['name']) ?></h3>
                                        <p class="text-gray-600 text-sm">Perfect for focused study</p>
                                    </div>
                                    <?php if ($room['type'] === 'Premium'): ?>
                                        <span class="badge-premium">Premium</span>
                                    <?php endif; ?>
                                </div>
                                
                                <a href="room_detail.php?id=<?= $room['id'] ?>" class="btn-primary w-full block text-center mt-4">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
