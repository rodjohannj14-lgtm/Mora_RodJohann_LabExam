<?php
require __DIR__ . '/includes/bootstrap.php';

if (!is_logged_in()) {
    flash('error', 'Log in to see that page.');
    redirect('index.php');
}

$tagline = 'Your cup is waiting.';
$first   = explode(' ', (string)$_SESSION['user_name'])[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home · Cafe ni Rod</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Figtree:wght@400;500;600&family=Yellowtail&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/scene.php'; ?>
<main class="center">
  <header class="logo">
    <p class="logo-name">Cafe ni Rod</p>
    <p class="logo-sub">Coffee and good company</p>
  </header>
  <div class="card">

      <h1>Hello, <?= e($first) ?></h1>
      <p class="lead">Welcome in. Your table is ready.</p>
      <div class="alert alert-success" role="status">Login successful.</div>
      <a class="btn btn-ghost" href="logout.php">Log out</a>
    </div>
</main>
</body>
</html>
