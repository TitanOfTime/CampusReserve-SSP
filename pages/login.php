<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CampusReserve</title>
    <link rel="stylesheet" href="../resources/style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
    
    <div class="w-full max-w-md px-6">
        <!-- Logo/Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl mb-4">
                <span class="text-2xl font-bold text-white">CR</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">CampusReserve</h1>
            <p class="text-gray-600 mt-2">Find your perfect study spot</p>
        </div>

        <!-- Login Card -->
        <div class="card p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Welcome Back</h2>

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

            <form action="../api/login_process.php" method="POST" class="space-y-4">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="input-field"
                        placeholder="your.email@university.edu"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="input-field"
                        placeholder="Enter your password"
                    >
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn-primary w-full mt-6">
                    Sign In
                </button>
            </form>

            <!-- Register Link -->
            <p class="text-center text-gray-600 mt-6">
                Don't have an account? 
                <a href="register.php" class="text-blue-600 hover:text-blue-700 font-semibold">Create one</a>
            </p>
        </div>
    </div>

</body>
</html>
