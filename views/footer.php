
<?php
// footer.php
?>
<footer class="bg-black text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center mb-4">
                    <div class="bg-blue-600 text-white p-2 rounded-full mr-3">
                        <div class="w-8 h-8 flex items-center justify-center font-bold">BMW</div>
                    </div>
                    <span class="text-xl font-semibold">BMW Group</span>
                </div>
                <p class="text-gray-400">
                    Driving the future of mobility with innovation and sustainability.
                </p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="#home" class="text-gray-400 hover:text-blue-600 transition-colors">Home</a></li>
                    <li><a href="#vehicles" class="text-gray-400 hover:text-blue-600 transition-colors">Vehicles</a></li>
                    <li><a href="#innovation" class="text-gray-400 hover:text-blue-600 transition-colors">Innovation</a></li>
                    <li><a href="#about" class="text-gray-400 hover:text-blue-600 transition-colors">About</a></li>
                    <li><a href="#contact" class="text-gray-400 hover:text-blue-600 transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span class="text-gray-400">+1 (800) BMW-HELP</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-gray-400">support@bmwgroup.com</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-6 text-center text-gray-400">
            <p>&copy; <?php echo date('Y'); ?> BMW Group. All rights reserved.</p>
        </div>
    </div>
</footer>