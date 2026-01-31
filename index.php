<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusReserve - University Room Booking</title>
    <link rel="stylesheet" href="./resources/style.css">
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- A. Navigation Bar (Sticky Top) -->
    <nav class="sticky top-0 z-50 bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-lg">CR</span>
                </div>
                <span class="text-xl font-bold text-gray-900">CampusReserve</span>
            </div>

            <!-- Nav Links -->
            <div class="flex items-center gap-4">
                <a href="pages/login.php" class="text-gray-600 hover:text-gray-900 font-medium">Sign In</a>
                <a href="pages/register.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition-colors">
                    Get Started
                </a>
            </div>
        </div>
    </nav>

    <!-- B. Hero Section -->
    <section class="py-16 lg:py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <!-- Text Left -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Find your perfect study environment.
                    </h1>
                    <p class="text-lg text-gray-600 mb-8">
                        Stop wandering the halls. Reserve soundproof pods, collaboration tables, and quiet desks instantly.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="pages/register.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition-colors text-center">
                            Book a Room
                        </a>
                        <a href="#features" class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-8 rounded-lg border border-gray-300 transition-colors text-center">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Image Right -->
                <div class="lg:w-1/2">
                    <img 
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&auto=format&fit=crop" 
                        alt="Students studying" 
                        class="rounded-2xl shadow-lg w-full h-80 lg:h-96 object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- C. Features Grid -->
    <section id="features" class="py-16 lg:py-24 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Why choose CampusReserve?</h2>
                <p class="text-gray-600">Everything you need to find and book your ideal study space.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Real-time Availability</h3>
                    <p class="text-gray-600">See what's free right now. No more guessing or walking around campus.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Premium Pods</h3>
                    <p class="text-gray-600">Soundproof spaces for deep work. Perfect for focused study sessions.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Instant Confirmation</h3>
                    <p class="text-gray-600">No waiting for approval. Book and get confirmed immediately.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- D. Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-gray-500 text-sm">
                &copy; 2026 CampusReserve. Built for APIIT Assignment.
            </p>
        </div>
    </footer>

</body>
</html>
