<?php
// views/innovation.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<div class="border-t border-gray-700 w-1/2 mx-auto"></div>
<section id="innovation" class="py-20 bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="lg:order-2">
        <h2 class="text-3xl lg:text-4xl font-bold text-gray-200 mb-6">Innovation at the BMW Group</h2>
        <p class="text-lg text-gray-300 mb-6">
          Our commitment to innovation drives us to explore new frontiers in automotive 
          technology. From electric powertrains to autonomous driving systems, we're 
          shaping the future of mobility.
        </p>
        <p class="text-lg text-gray-300 mb-8">
          Through substantial investments in research and development, we continue to 
          deliver breakthrough technologies that enhance performance, safety, and 
          sustainability across our entire vehicle portfolio.
        </p>
        <div class="grid grid-cols-2 gap-6 mb-8">
          <div><div class="text-2xl font-bold text-blue-400 mb-2">€7B+</div><div class="text-gray-300">Annual R&amp;D Investment</div></div>
          <div><div class="text-2xl font-bold text-blue-400 mb-2">15,000+</div><div class="text-gray-300">R&amp;D Engineers</div></div>
        </div>
        <button class="border px-4 py-2 rounded-md border-white text-white hover:bg-white/10 transition hover:text-gray-500">Explore Innovation</button>
      </div>

      <div class="lg:order-1 relative">
        <img src="<?php echo htmlspecialchars($cfg->images->innovation); ?>" alt="BMW Technology and Innovation" class="w-full h-auto rounded-lg shadow-xl" />
      </div>
    </div>
  </div>
</section>
