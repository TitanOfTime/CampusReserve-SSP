<?php
require_once __DIR__ . '/../functions/auth.php';

check_logged_in();
$user = get_logged_in_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="bg-gray-50">

    <!-- Mobile/Tablet Layout -->
    <div class="lg:hidden min-h-screen pb-20">
        <header class="bg-white px-6 py-4 sticky top-0 z-10 shadow-sm">
            <h1 class="text-xl font-bold text-gray-900">Profile</h1>
        </header>

        <div class="px-6 py-8">
            <!-- User Info Card -->
            <div class="card p-6 mb-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-2xl font-bold text-white"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($user['name']) ?></h2>
                        <p class="text-gray-600"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>

                <!-- Membership Status -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-2">Membership Status</p>
                    <?php if ($user['is_premium']): ?>
                        <span class="badge-premium text-base">Premium Member</span>
                    <?php else: ?>
                        <span class="inline-block px-3 py-1 text-sm font-medium text-gray-700 bg-gray-200 rounded-full">Free Member</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Logout Button -->
            <a href="../api/logout.php" class="btn-primary w-full block text-center">
                Logout
            </a>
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
                
                <a href="my_bookings.php" class="nav-inactive flex flex-col items-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-xs mt-1">Bookings</span>
                </a>
                
                <a href="profile.php" class="nav-active flex flex-col items-center">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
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
                
                <a href="my_bookings.php" class="nav-inactive p-3 rounded-xl hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </a>
                
                <a href="profile.php" class="nav-active p-3 rounded-xl bg-blue-50">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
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
            <div class="max-w-2xl mx-auto">
                <h1 class="text-4xl font-bold text-gray-900 mb-8">Profile</h1>

                <!-- User Info Card -->
                <div class="card p-8 mb-6">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-3xl font-bold text-white"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($user['name']) ?></h2>
                            <p class="text-gray-600 text-lg"><?= htmlspecialchars($user['email']) ?></p>
                        </div>
                    </div>

                    <!-- Membership Status -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <p class="text-sm text-gray-600 mb-3">Membership Status</p>
                        <?php if ($user['is_premium']): ?>
                            <div class="flex items-center justify-between">
                                <span class="badge-premium text-lg">Premium Member</span>
                                <p class="text-sm text-gray-600">Access to all rooms including premium pods</p>
                            </div>
                        <?php else: ?>
                            <div>
                                <span class="inline-block px-4 py-2 text-base font-medium text-gray-700 bg-gray-200 rounded-full mb-3">Free Member</span>
                                <p class="text-sm text-gray-600">Upgrade to Premium to access special rooms like Media Pods</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Logout Button -->
                <a href="../api/logout.php" class="btn-primary w-full block text-center">
                    Logout
                </a>
            </div>
        </main>
    </div>

</body>
</html>
