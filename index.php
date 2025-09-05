<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMW Group</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/style.css">
</head>
<body class="bg-background text-foreground">

    <!-- Header -->
    <?php include 'views/header.php'; ?>

    <!-- Hero -->
    <?php include 'views/hero.php'; ?>

    <!-- About -->
    <?php include 'views/about.php'; ?>

    <!-- Features -->
    <?php include 'views/features.php'; ?>

    <!-- Contact -->
    <?php include 'views/contact.php'; ?>

    <!-- Footer -->
    <?php include 'views/footer.php'; ?>
</body>
</html>