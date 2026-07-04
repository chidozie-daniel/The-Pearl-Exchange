<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_guest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare("SELECT * FROM members WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        login($user['id']);
        redirect('dashboard');
    } else {
        set_flash('error', 'Invalid email or password.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — The PearlX</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    .font-brand { font-family: 'Sora', sans-serif; }
    body { font-family: 'Inter', sans-serif; min-height: 100vh; }
  </style>
</head>
<body class="antialiased">

<section class="min-h-screen flex items-center justify-center px-6 py-12 relative">
  <div class="absolute inset-0 -z-10">
    <img src="https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=1600&fit=crop" alt="" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-white/90"></div>
  </div>
  <div class="w-full max-w-md">

    <!-- Brand mark -->
    <div class="flex items-center justify-center gap-3 mb-8">
      <div class="w-10 h-10 rounded-full bg-[#0F1F3D] flex items-center justify-center shrink-0 transition">
        <i data-lucide="shell" class="w-5 h-5 text-white"></i>
      </div>
      <div>
        <h1 class="font-brand text-2xl font-light text-gray-900 leading-tight">Welcome back</h1>
        <p class="text-sm text-gray-400 font-light">Sign in to your The PearlX account.</p>
      </div>
    </div>

    <?php if ($error = get_flash('error')): ?>
      <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm rounded-xl flex items-center gap-3" role="alert">
        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i> <?= e($error) ?>
      </div>
    <?php endif; ?>

    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-stone-200 shadow-xl shadow-stone-100/50 border-t-2 border-t-gray-900 px-10 pt-10 pb-2 relative overflow-hidden">
      <div class="absolute top-0 right-0 p-10 opacity-5 pointer-events-none">
        <i data-lucide="key" class="w-32 h-32 text-gray-400"></i>
      </div>

      <form method="POST" action="<?= site_url('login') ?>" class="space-y-4" novalidate>
        <?= csrf_field() ?>

        <div class="space-y-1">
          <label for="email" class="text-xs tracking-wide text-gray-400 ml-1">Email Address <span class="text-rose-400">*</span></label>
          <input type="email" id="email" name="email" required autocomplete="email" autofocus
            placeholder="john@example.com"
            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
        </div>

        <div class="space-y-1">
          <label for="password" class="text-xs tracking-wide text-gray-400 ml-1">Password <span class="text-rose-400">*</span></label>
          <div class="relative">
            <input type="password" id="password" name="password" required autocomplete="current-password"
              placeholder="••••••••"
              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition pr-11">
            <button type="button" id="toggle-pw" aria-label="Toggle password visibility"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-600 transition">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
          <p class="text-right mt-1">
            <span class="text-[10px] text-gray-300 italic">Forgot your password? Contact support.</span>
          </p>
        </div>

        <div class="pt-2 space-y-3">
          <button type="submit"
            class="w-full py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 transition-all flex items-center justify-center gap-2 shadow-lg shadow-gray-900/20">
            Access Dashboard <i data-lucide="log-in" class="w-4 h-4 text-white/60"></i>
          </button>
          <a href="<?= site_url() ?>"
            class="w-full py-3 border border-gray-200 text-gray-500 text-sm font-light rounded-xl hover:bg-gray-50 hover:border-gray-300 transition flex items-center justify-center gap-2">
            <i data-lucide="arrow-left" class="w-4 h-4 text-gray-300"></i> Back to Home
          </a>
        </div>
      </form>

      <div class="mt-4 py-4 border-t border-gray-100 text-center">
        <p class="text-xs text-gray-400">
          Not a member yet? <a href="<?= site_url('member') ?>" class="text-gray-900 font-medium border-b border-gray-300 ml-1">Apply for access</a>
        </p>
      </div>
    </div>

    <!-- Trust strip -->
    <div class="mt-6 flex items-center justify-center gap-5 text-xs text-gray-400">
      <span class="flex items-center gap-1.5"><i data-lucide="lock" class="w-4 h-4 text-amber-400"></i> Secure</span>
      <span class="w-px h-4 bg-gray-200"></span>
      <span class="flex items-center gap-1.5"><i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i> Encrypted</span>
    </div>

  </div>
</section>

<script>
(function () {
  lucide.createIcons();

  var btn = document.getElementById('toggle-pw');
  var pw  = document.getElementById('password');
  btn.addEventListener('click', function () {
    var show = pw.type === 'password';
    pw.type  = show ? 'text' : 'password';
    btn.innerHTML = show
      ? '<i data-lucide="eye-off" class="w-4 h-4"></i>'
      : '<i data-lucide="eye" class="w-4 h-4"></i>';
    lucide.createIcons();
  });
})();
</script>
</body>
</html>
