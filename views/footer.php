<?php
// views/footer.php 
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<footer class="bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-8">
      <!-- Column 1: -->
      <div>
        <div class="flex items-center mb-4">
          <div class="bg-blue-600 text-white p-2 rounded-full mr-3 flex items-center justify-center w-10 h-10">
            <span class="font-bold">BMW</span>
          </div>
          <span class="text-xl font-semibold"><?php echo htmlspecialchars($cfg->siteName); ?></span>
        </div>

        <p class="text-gray-400 mb-6">Driving the future of mobility with innovation and sustainability.</p>

        <h4 class="text-lg font-semibold text-white mb-4">Contact Us</h4>
        <div class="space-y-3 text-gray-400">
          <div class="flex items-center">
            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span><?php echo htmlspecialchars($cfg->phone); ?></span>
          </div>

          <div class="flex items-center">
            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span><?php echo htmlspecialchars($cfg->email); ?></span>
          </div>
        </div>
      </div>

      <!-- Column 2: -->
      <div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
          <!-- Quick Links -->
          <div>
            <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
            <ul class="space-y-3 text-gray-400">
              <?php foreach ($cfg->nav as $label => $href): ?>
                <li>
                  <a href="<?php echo htmlspecialchars($href); ?>" class="hover:text-white transition"><?php echo htmlspecialchars($label); ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- Our Brands -->
          <div>
            <h3 class="text-lg font-semibold text-white mb-4">Our Brands</h3>
            <ul class="space-y-3 text-gray-400">
              <li><a href="#" class="hover:text-white transition">BMW</a></li>
              <li><a href="#" class="hover:text-white transition">MINI</a></li>
              <li><a href="#" class="hover:text-white transition">Rolls-Royce Motor Cars</a></li>
              <li><a href="#" class="hover:text-white transition">BMW Motorrad</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Column 3: -->
      <div>
        <h3 class="text-lg font-semibold text-white mb-4">About</h3>
        <p class="text-gray-400">Learn more about our history, technology and services across the BMW Group.</p><br>
        <button class="border px-4 py-2 rounded-md border-white text-white hover:bg-white/10 transition hover:text-gray-500">Learn More</button>
    </div>
    </div>

    <div class="pt-6 border-t border-gray-800 text-center">
      <div class="flex flex-wrap justify-center gap-6 mb-4 text-sm">
        <?php foreach ($cfg->footerLinks as $label => $href): ?>
          <a href="<?php echo htmlspecialchars($href); ?>" class="text-gray-400 hover:text-white transition"><?php echo htmlspecialchars($label); ?></a>
        <?php endforeach; ?>
      </div>
      <p class="text-gray-500 text-sm">&copy; <?php echo htmlspecialchars($cfg->year); ?> <?php echo htmlspecialchars($cfg->siteName); ?>. All rights reserved.</p>
    </div>
  </div>
</footer>
