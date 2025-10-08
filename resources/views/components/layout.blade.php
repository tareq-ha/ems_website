<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BDCOM EMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div>
                    <a href="/" class="text-xl font-bold text-gray-800">BDCOM EMS</a>
                </div>
                <div class="hidden md:flex items-center">
                    <a href="/" class="px-4 text-gray-600 hover:text-gray-800">Home</a>
                    <a href="/about" class="px-4 text-gray-600 hover:text-gray-800">About Us</a>
                    <a href="/products" class="px-4 text-gray-600 hover:text-gray-800">Products</a>
                    <a href="/contact" class="px-4 text-gray-600 hover:text-gray-800">Contact Us</a>
                </div>
                <div class="md:hidden">
                    <button id="menu-button" class="text-gray-600 hover:text-gray-800 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="md:hidden hidden">
            <a href="/" class="block px-4 py-2 text-gray-600 hover:text-gray-800">Home</a>
            <a href="/about" class="block px-4 py-2 text-gray-600 hover:text-gray-800">About Us</a>
            <a href="/products" class="block px-4 py-2 text-gray-600 hover:text-gray-800">Products</a>
            <a href="/contact" class="block px-4 py-2 text-gray-600 hover:text-gray-800">Contact Us</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="bg-white shadow-md mt-8">
        <div class="container mx-auto px-4 py-4 text-center text-gray-600">
            &copy; {{ date('Y') }} BDCOM Online Ltd. All Rights Reserved.
        </div>
    </footer>

    <script>
        document.getElementById('menu-button').addEventListener('click', function() {
            var mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
            } else {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
