<?php
// views/contact.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<div class="border-t border-gray-700 w-1/2 mx-auto"></div>
<section id="contact" class="py-20 bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl lg:text-4xl font-bold text-white mb-12 text-center">Get in Touch</h2>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <div>
        <h3 class="text-xl font-semibold text-white mb-4">Contact Information</h3>
        <div class="space-y-4">
          <div class="flex items-center">
            <svg class="w-5 h-5 mr-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span class="text-gray-300"><?php echo htmlspecialchars($cfg->phone); ?></span>
          </div>
          <div class="flex items-center">
            <svg class="w-5 h-5 mr-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="text-gray-300"><?php echo htmlspecialchars($cfg->email); ?></span>
          </div>
        </div>
      </div>

      <div>
        <h3 class="text-xl font-semibold text-white mb-4">Send Us a Message</h3>
        <div class="space-y-4">
          <input type="text" placeholder="Your Name" class="w-full px-4 py-2 border border-gray-700 rounded-md focus:outline-none focus:ring focus:ring-blue-600 bg-gray-800 text-white">
          <input type="email" placeholder="Your Email" class="w-full px-4 py-2 border border-gray-700 rounded-md focus:outline-none focus:ring focus:ring-blue-600 bg-gray-800 text-white">
          <textarea placeholder="Your Message" class="w-full px-4 py-2 border border-gray-700 rounded-md focus:outline-none focus:ring focus:ring-blue-600 h-32 bg-gray-800 text-white"></textarea>
          <button class="border px-4 py-2 rounded-md border-white text-white hover:bg-white/10 transition hover:text-gray-500">Send Message</button>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="border-t border-gray-700 w-1/2 mx-auto"></div>
