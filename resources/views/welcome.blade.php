<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DLP Asset Tracker | Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <span class="text-xl font-bold text-gray-800 uppercase tracking-wider">DLP Asset Tracker</span>
            </div>
            
            <div class="space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h1 class="text-5xl font-extrabold text-gray-900 leading-tight">
                Secure & Track Your <span class="text-blue-600">School Assets</span> With Ease.
            </h1>
            <p class="mt-6 text-lg text-gray-600 leading-relaxed">
                A specialized inventory management system designed for the Digital Literacy Programme. Monitor tablets, laptops, and infrastructure across your school in real-time.
            </p>
            <div class="mt-10 flex space-x-4">
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-8 py-4 rounded-lg font-bold shadow-lg hover:bg-blue-700 transition">Register Your School</a>
                <a href="#features" class="bg-white border border-gray-300 text-gray-700 px-8 py-4 rounded-lg font-bold hover:bg-gray-50 transition">Learn More</a>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="bg-blue-100 p-8 rounded-3xl shadow-inner">
                <img src="https://img.freepik.com/free-vector/inventory-management-system-concept-illustration_114360-1495.jpg" alt="Inventory Management" class="rounded-2xl shadow-2xl">
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="bg-blue-800 py-16 text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">
            <div>
                <p class="text-4xl font-bold">100%</p>
                <p class="text-blue-200 mt-2">Visibility on Devices</p>
            </div>
            <div>
                <p class="text-4xl font-bold">Real-time</p>
                <p class="text-blue-200 mt-2">Status Updates</p>
            </div>
            <div>
                <p class="text-4xl font-bold">Secure</p>
                <p class="text-blue-200 mt-2">Cloud Storage</p>
            </div>
        </div>
    </section>
</body>
</html>