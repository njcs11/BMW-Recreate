<?php
// views/features.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<section id="vehicles" class="py-20 bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">Why Choose BMW</h2>
      <p class="text-xl text-gray-300 max-w-3xl mx-auto">
        Discover what sets BMW apart as the world's leading luxury automotive manufacturer.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $features = [
        ['title'=>'Performance Excellence','desc'=>'Cutting-edge engine technology and precision engineering deliver unmatched performance and efficiency.','icon'=>'M13 10V3L4 14h7v7l9-11h-7z'],
        ['title'=>'Advanced Safety','desc'=>'Industry-leading safety features and intelligent driver assistance systems protect what matters most.','icon'=>'M12 11c1.38 0 2.5-1.12 2.5-2.5S13.38 6 12 6s-2.5 1.12-2.5 2.5S10.62 11 12 11zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z'],
        ['title'=>'Luxury Craftsmanship','desc'=>'Premium materials and meticulous attention to detail create an unparalleled luxury experience.','icon'=>'M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z'],
        ['title'=>'Global Presence','desc'=>'With operations in over 150 countries, BMW delivers excellence wherever you are in the world.','icon'=>'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z'],
        ['title'=>'Innovation Leader','desc'=>'Pioneering technologies in electric mobility, autonomous driving, and connected services.','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['title'=>'Customer Focused','desc'=>'Dedicated to providing exceptional service and building lasting relationships with our customers.','icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
      ];
      foreach ($features as $f): ?>
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 border-none shadow-lg hover:shadow-xl transition-shadow duration-300 rounded-lg overflow-hidden">
          <div class="p-8 text-center">
            <div class="bg-blue-900/20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
              <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $f['icon']; ?>"></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-white mb-3"><?php echo htmlspecialchars($f['title']); ?></h3>
            <p class="text-gray-300 leading-relaxed"><?php echo htmlspecialchars($f['desc']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-12">
      <p class="text-lg text-gray-300 mb-6">Ready to experience the ultimate driving machine?</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">Browse Our Models</button>
        <button class="border border-white text-white hover:bg-white/10 transition hover:text-gray-500 px-8 py-3 rounded-lg font-medium">Find a Dealer</button>
      </div>
    </div>
  </div>
</section>
