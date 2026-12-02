<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) { redirect('dashboard.php'); }

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(clean('email'));
    $password = (string)($_POST['password'] ?? '');

    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($email === '') {
            $errors['email'] = 'Enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'That email doesn\'t look right. Check for typos, like a missing @.';
        }

        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }

        if (!$errors) {
            $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = (int)$user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                redirect('dashboard.php');
            }
            // One generic message so we never reveal which part was wrong.
            $errors['form'] = 'Email or password is incorrect. Try again, or create an account.';
        }
    }
}

$flash   = take_flash();
$tagline = 'Your table is ready.';
$title   = 'Log in';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · Cafe ni Rod</title>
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

      <h1>Welcome back</h1>
      <p class="lead">Your usual is one log in away.</p>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <?php if (isset($errors['form'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
      <?php endif; ?>

      <form method="post" action="index.php" novalidate data-validate="login">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" autocomplete="email" required>
          <p class="msg" data-for="email"><?= e($errors['email'] ?? '') ?></p>
        </div>

        <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
          <label for="password">Password</label>
          <div class="pw-wrap">
            <input type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" data-toggle="password" aria-label="Show password">Show</button>
          </div>
          <p class="msg" data-for="password"><?= e($errors['password'] ?? '') ?></p>
        </div>

        <button type="submit" class="btn">Log in</button>
      </form>

      <p class="switch">New here? <a href="register.php">Create an account</a></p>
    </div>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
