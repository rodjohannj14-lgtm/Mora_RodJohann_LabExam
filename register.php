<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) { redirect('dashboard.php'); }

$errors = [];
$name   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean('full_name');
    $email    = strtolower(clean('email'));
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['confirm_password'] ?? '');

    if (!csrf_valid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        // Full name
        if ($name === '') {
            $errors['full_name'] = 'Enter your full name.';
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
            $errors['full_name'] = 'Your name should be 2 to 50 characters long.';
        } elseif (!preg_match("/^[\p{L}][\p{L} .'\-]*$/u", $name)) {
            $errors['full_name'] = 'Use letters only. Spaces, apostrophes, dots and hyphens are fine.';
        }

        // Email
        if ($email === '') {
            $errors['email'] = 'Enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'That email doesn\'t look right. Try something like name@example.com.';
        } else {
            $stmt = db()->prepare('SELECT 1 FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email already has an account. Try logging in instead.';
            }
        }

        // Password
        if ($password === '') {
            $errors['password'] = 'Create a password.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Use at least 8 characters.';
        } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors['password'] = 'Mix uppercase letters, lowercase letters, and a number.';
        }

        // Confirm password
        if ($confirm === '') {
            $errors['confirm_password'] = 'Type your password again to confirm it.';
        } elseif ($password !== $confirm) {
            $errors['confirm_password'] = 'The passwords don\'t match. Check both fields.';
        }

        if (!$errors) {
            $stmt = db()->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (:n, :e, :p)');
            $stmt->execute([
                ':n' => $name,
                ':e' => $email,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            flash('success', 'Account created. Log in to grab your seat.');
            redirect('index.php');
        }
    }
}

$tagline = 'Pull up a chair.';
$title   = 'Create account';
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

      <h1>Join Cafe ni Rod</h1>
      <p class="lead">Make an account and take a seat. It takes under a minute.</p>

      <?php if (isset($errors['form'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
      <?php elseif ($errors): ?>
        <div class="alert alert-error" role="alert">Fix the highlighted fields and try again.</div>
      <?php endif; ?>

      <form method="post" action="register.php" novalidate data-validate="register">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="field <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
          <label for="full_name">Full name</label>
          <input type="text" id="full_name" name="full_name" value="<?= e($name) ?>" placeholder="Maria Santos" autocomplete="name" required>
          <p class="msg" data-for="full_name"><?= e($errors['full_name'] ?? '') ?></p>
        </div>

        <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" autocomplete="email" required>
          <p class="msg" data-for="email"><?= e($errors['email'] ?? '') ?></p>
        </div>

        <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
          <label for="password">Password</label>
          <div class="pw-wrap">
            <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required>
            <button type="button" class="pw-toggle" data-toggle="password" aria-label="Show password">Show</button>
          </div>
          <div class="strength" id="strength" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
          <p class="hint" id="strength-label">Use upper and lowercase letters plus a number.</p>
          <p class="msg" data-for="password"><?= e($errors['password'] ?? '') ?></p>
        </div>

        <div class="field <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
          <label for="confirm_password">Confirm password</label>
          <div class="pw-wrap">
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Type it once more" autocomplete="new-password" required>
            <button type="button" class="pw-toggle" data-toggle="confirm_password" aria-label="Show password">Show</button>
          </div>
          <p class="msg" data-for="confirm_password"><?= e($errors['confirm_password'] ?? '') ?></p>
        </div>

        <button type="submit" class="btn">Create account</button>
      </form>

      <p class="switch">Already have an account? <a href="index.php">Log in</a></p>
    </div>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
