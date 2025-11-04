<?php
// index.php - main entry
$cfg = require __DIR__ . '/config.php';
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BMW - The Ultimate Driving Machine</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/public/style.css">
</head>
  
  <!-- Ensure no white flash above fixed header and set page background -->
  <style>
    html, body {
      background: linear-gradient(90deg, #000 0%, #0b1220 50%, #000 100%);  
    }
  </style>
  

  <?php
  // include view parts (we pass $cfg into included files for convenience)
  include __DIR__ . '/views/header.php';
  include __DIR__ . '/views/hero.php';
  include __DIR__ . '/views/features.php';
  include __DIR__ . '/views/about.php';
  include __DIR__ . '/views/innovation.php';
  include __DIR__ . '/views/contact.php';
  include __DIR__ . '/views/footer.php';
  ?>

</body>
</html>
