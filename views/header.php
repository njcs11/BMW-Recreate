<link rel="stylesheet" href="/public/style.css">
<?php
// header.php
?>
<header class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="bg-blue-600 text-white p-2 rounded-full mr-3">
                    <div class="w-8 h-8 flex items-center justify-center font-bold">BMW</div>
                </div>
                <span class="text-xl font-semibold text-gray-900">BMW Group</span>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8">
                <a href="#home" class="text-gray-700 hover:text-blue-600 transition-colors">Home</a>
                <a href="#vehicles" class="text-gray-700 hover:text-blue-600 transition-colors">Vehicles</a>
                <a href="#innovation" class="text-gray-700 hover:text-blue-600 transition-colors">Innovation</a>
                <a href="#about" class="text-gray-700 hover:text-blue-600 transition-colors">About</a>
                <a href="#contact" class="text-gray-700 hover:text-blue-600 transition-colors">Contact</a>
            </nav>

            <!-- Contact Info & CTA -->
            <div class="hidden lg:flex items-center space-x-4">
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>+1 (800) BMW-HELP</span>
                </div>
                <button class="border border-blue-600 text-blue-600 px-4 py-2 rounded-md hover:bg-blue-600 hover:text-white transition-colors">Schedule Test Drive</button>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>
    </div>
</header>