<?php
// views/hero.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<section id="home" class="relative bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="absolute inset-0 bg-black bg-opacity-40"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6">
        <h1 class="text-4xl lg:text-6xl font-bold leading-tight">
          The Ultimate
          <br />
          <span class="text-blue-300">Driving Machine</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-lg">
          Experience unparalleled luxury, performance, and innovation with BMW. 
          Where engineering excellence meets sophisticated design.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
          <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 lg:py-3 rounded-md text-base lg:text-lg font-medium">Explore Vehicles</button>
          <button class="border border-white text-white hover:bg-white/10 transition hover:text-gray-500 px-8 py-2 lg:py-3 rounded-md text-base lg:text-lg font-medium">Schedule Test Drive</button>
        </div>

        <div class="grid grid-cols-3 gap-6 pt-8">
          <div>
            <div class="text-2xl font-bold">100+</div>
            <div class="text-blue-200">Years of Excellence</div>
          </div>
          <div>
            <div class="text-2xl font-bold">2.5M+</div>
            <div class="text-blue-200">Vehicles Sold Annually</div>
          </div>
          <div>
            <div class="text-2xl font-bold">31</div>
            <div class="text-blue-200">Countries Worldwide</div>
          </div>
        </div>
      </div>

      <div class="relative">
        <div class="relative z-10">
          <img src="<?php echo htmlspecialchars($cfg->images->hero); ?>" alt="BMW Luxury Vehicle" class="w-full h-auto rounded-lg shadow-2xl" />
        </div>
      </div>
    </div>
  </div>
</section>
