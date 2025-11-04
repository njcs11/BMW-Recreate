<?php
// views/about.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<div class="border-t border-gray-700 w-1/2 mx-auto"></div>
<section id="about" class="py-20 bg-gradient-to-r from-black via-slate-900 to-black text-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
      <div>
        <h2 class="text-3xl lg:text-4xl font-bold text-gray-200 mb-6">This is the BMW Group</h2>
        <p class="text-lg text-gray-300 mb-6">
          Since 1916, BMW has been at the forefront of automotive innovation. From our 
          headquarters in Munich, we've consistently pushed the boundaries of engineering, 
          design, and sustainability.
        </p>
        <p class="text-lg text-gray-300 mb-8">
          Today, we're leading the transformation to electric mobility while maintaining 
          our commitment to the ultimate driving experience. Our vision extends beyond 
          vehicles to create a sustainable future for generations to come.
        </p>
        <div class="space-y-4 mb-8">
          <div class="flex items-center"><div class="w-2 h-2 bg-blue-600 rounded-full mr-3"></div><span class="text-gray-300">Founded in 1916 in Munich, Germany</span></div>
          <div class="flex items-center"><div class="w-2 h-2 bg-blue-600 rounded-full mr-3"></div><span class="text-gray-300">Over 120,000 employees worldwide</span></div>
          <div class="flex items-center"><div class="w-2 h-2 bg-blue-600 rounded-full mr-3"></div><span class="text-gray-300">Production facilities on four continents</span></div>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">Learn Our History</button>
      </div>

      <div class="relative">
        <img src="<?php echo htmlspecialchars($cfg->images->about); ?>" alt="BMW Manufacturing Facility" class="w-full h-auto rounded-lg shadow-xl" />
      </div>
    </div>
  </div>
</section>
