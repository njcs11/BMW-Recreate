<?php
// views/header.php
if (!isset($cfg)) $cfg = require __DIR__ . '/../config.php';
?>
<header role="navigation" class="fixed top-0 left-0 w-full z-50">
  <div class="backdrop-blur-md bg-white/6 border-b border-white/10 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">

        <!-- Left: Brand (no small logos row) -->
        <div class="flex items-center space-x-6">
          <div class="flex items-center">
            <div class="bg-gradient-to-r from-<?php echo $cfg->primaryAccent; ?> to-blue-400 text-white p-2 rounded-full shadow-md mr-3">
              <div class="w-8 h-8 flex items-center justify-center font-bold">BMW</div>
            </div>
            <span class="text-lg font-semibold tracking-wide text-white"><?php echo htmlspecialchars($cfg->siteName); ?></span>
          </div>
        </div>

        <!-- Nav -->
        <nav class="hidden md:flex space-x-10">
          <?php foreach ($cfg->nav as $label => $href): ?>
            <a href="<?php echo htmlspecialchars($href); ?>" class="text-white/90 hover:text-white transition"><?php echo htmlspecialchars($label); ?></a>
          <?php endforeach; ?>
        </nav>

        <!-- Right -->
        <div class="flex items-center space-x-4">
          <div class="hidden lg:flex items-center text-sm text-white/80">
            <svg class="w-4 h-4 mr-2 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span><?php echo htmlspecialchars($cfg->phone); ?></span>
          </div>

          <a href="#" class="hidden lg:inline-flex items-center px-4 py-2 border border-white/20 rounded-lg text-sm font-medium text-white/95 hover:bg-white/10 transition">Schedule Test Drive</a>

          <button id="mobileBtn" aria-label="Open mobile menu" class="md:hidden p-2 rounded-md border border-white/10 hover:bg-white/5">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile nav -->
  <div id="mobileNav" class="hidden md:hidden backdrop-blur-md bg-white/6 border-t border-white/8">
    <div class="px-4 py-3 space-y-2">
      <?php foreach ($cfg->nav as $label => $href): ?>
        <a href="<?php echo htmlspecialchars($href); ?>" class="block text-white py-2"><?php echo htmlspecialchars($label); ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <style>
    header .backdrop-blur-md {
      background: rgba(255,255,255,0.06);
      -webkit-backdrop-filter: blur(10px);
      backdrop-filter: blur(10px);
    }
    #mobileNav.backdrop-blur-md {
      background: rgba(255,255,255,0.05);
      -webkit-backdrop-filter: blur(12px);
      backdrop-filter: blur(12px);
    }
  </style>

  <script>
    (function(){
      const btn = document.getElementById('mobileBtn');
      const nav = document.getElementById('mobileNav');
      if (!btn || !nav) return;
      btn.addEventListener('click', () => nav.classList.toggle('hidden'));
      nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.add('hidden')));
    })();
  </script>
</header>
