<?php
$divisions = db()->query("SELECT slug, title, icon FROM divisions")->fetchAll();

$navItems = [
    ['label' => 'Home', 'href' => '', 'icon' => 'home'],
    ['label' => 'Governance', 'href' => 'governance', 'icon' => 'gavel'],
];
$app = app_config();
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="color-scheme" content="light">
  <link rel="icon" type="image/x-icon" href="<?= site_url('favicon.ico') ?>">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    // Tailwind theme tokens (CDN mode)
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ink: '#0B1220',
            brand: {
              50:  '#EFF6FF',
              100: '#DBEAFE',
              200: '#BFDBFE',
              300: '#93C5FD',
              400: '#60A5FA',
              500: '#3B82F6',
              600: '#2563EB',
              700: '#1D4ED8',
              800: '#1E40AF',
              900: '#1E3A8A'
            }
          },
          boxShadow: {
            soft: '0 12px 30px rgba(15, 23, 42, 0.08)',
            lift: '0 18px 45px rgba(15, 23, 42, 0.12)'
          }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500&family=Inter:wght@300;400;500&family=Open+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    .font-brand { font-family: 'Sora', sans-serif; }
    body { font-family: 'Inter', sans-serif; }
    :root {
      --navy: #0F1F3D;
      --navy-light: #162847;
      --blue: #2563EB;
      --blue-light: #3B82F6;
      --slate: #F4F6FA;
    }
    .pearlx-glow {
      background: radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.06) 0%, rgba(255, 255, 255, 0) 60%),
                  radial-gradient(circle at 80% 0%, rgba(15, 31, 61, 0.04) 0%, rgba(255, 255, 255, 0) 40%);
    }
    /* Global Blueprint Grid - Now Reactive */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background-image: 
        linear-gradient(to right, rgba(37,99,235,0.04) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(37,99,235,0.04) 1px, transparent 1px);
      background-size: 40px 40px;
      z-index: -20;
      pointer-events: none;
      mask-image: radial-gradient(circle 300px at var(--mouse-x, 50%) var(--mouse-y, 50%), black 0%, transparent 100%);
      -webkit-mask-image: radial-gradient(circle 300px at var(--mouse-x, 50%) var(--mouse-y, 50%), black 0%, transparent 100%);
    }
    /* Hero Interactive Mesh - disabled */
    .hero-grid { display: none; }
    .hero-brush { display: none; }
    .icon-soft { color: #9ca3af; transition: color 0.2s ease; }
    .hover-card { transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .hover-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
      border-color: rgba(229, 231, 235, 0.8);
      background-color: white !important;
    }
    .hover-card:hover .icon-soft { color: #4b5563; }
    
    /* Pearl Iridescent Effect */
    .pearlx-shimmer { position: relative; overflow: hidden; }
    .pearlx-shimmer::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.8) 0%, rgba(255, 255, 255, 0) 70%);
      opacity: 0;
      transition: opacity 0.6s ease, transform 0.6s ease;
      pointer-events: none;
      z-index: 0;
    }
    .pearlx-shimmer:hover::before { opacity: 0.4; transform: scale(0.5); }
    
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-12px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-float-delayed { animation: float 7s ease-in-out 1s infinite; }

    /* Active nav indicator */
    .active-pearl { position: relative; }
    .active-pearl::after {
      content: "";
      position: absolute;
      bottom: -6px;
      left: 50%;
      transform: translateX(-50%);
      width: 4px;
      height: 4px;
      background: #2563EB;
      border-radius: 50%;
      box-shadow: 0 0 8px rgba(37,99,235,0.4);
    }

    /* Dropdown Logic */
    .dropdown:hover .dropdown-menu {
      display: block;
      animation: fadeIn 0.2s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    /* Page Loading Bar */
    #page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: linear-gradient(to right, #0F1F3D, #2563EB);
      z-index: 100;
      transform: translateX(-100%);
      transition: transform 0.4s ease-in-out;
    }
    .loading #page-loader { transform: translateX(0); }

    /* Better focus rings (accessibility + polish) */
    :where(a, button, input, select, textarea):focus-visible {
      outline: none;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.35);
      border-radius: 0.75rem;
    }

    html {
      text-rendering: optimizeLegibility;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
  </style>
  <script>
    window.addEventListener('beforeunload', () => document.body.classList.add('loading'));
    window.addEventListener('load', () => document.body.classList.remove('loading'));
  </script>
</head>
<body class="<?= e($pageBodyClass) ?>">
  <div id="page-loader" aria-hidden="true"></div>
  <nav class="border-b border-gray-100 bg-white/95 backdrop-blur-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <a href="<?= site_url() ?>" class="flex items-center gap-2">
          <div class="w-7 h-7 rounded-full bg-[#0F1F3D] flex items-center justify-center shadow-sm">
              <i data-lucide="shell" class="w-4 h-4 text-white"></i>
          </div>
          <div class="font-brand text-lg font-light tracking-[-0.02em] text-gray-900">The PearlX</div>
        </a>

        <div class="hidden md:flex items-center space-x-8">
          <a href="<?= site_url() ?>" class="text-sm font-light transition flex items-center gap-1 <?= current_page() === 'index' ? 'text-gray-900 active-pearl' : 'text-gray-500 hover:text-gray-900' ?>">
            <i data-lucide="home" class="w-3.5 h-3.5 text-sky-500"></i> Home
          </a>

          <!-- Ecosystem Dropdown -->
          <div class="relative dropdown">
            <button class="text-sm font-light text-gray-500 hover:text-gray-900 transition flex items-center gap-1 py-4">
              <i data-lucide="layers" class="w-3.5 h-3.5 text-indigo-500"></i> Ecosystem <i data-lucide="chevron-down" class="w-3 h-3"></i>
            </button>
            <div class="dropdown-menu hidden absolute top-full left-0 w-64 bg-white border border-gray-100 rounded-xl shadow-xl p-4 mt-0">
              <div class="grid gap-2">
                <?php 
                $divColors = [
                  'capital'    => ['bg' => 'bg-emerald-50', 'icon' => 'text-emerald-500', 'hover' => 'group-hover:text-emerald-600'],
                  'knowledge'  => ['bg' => 'bg-amber-50',   'icon' => 'text-amber-500',   'hover' => 'group-hover:text-amber-600'],
                  'enterprise' => ['bg' => 'bg-indigo-50',  'icon' => 'text-indigo-500',  'hover' => 'group-hover:text-indigo-600'],
                  'digital'    => ['bg' => 'bg-sky-50',     'icon' => 'text-sky-500',     'hover' => 'group-hover:text-sky-600'],
                  'impact'     => ['bg' => 'bg-rose-50',    'icon' => 'text-rose-500',    'hover' => 'group-hover:text-rose-600'],
                ];
                foreach ($divisions as $div):
                  $colors = $divColors[$div['slug']] ?? ['bg' => 'bg-gray-50', 'icon' => 'text-gray-400', 'hover' => 'group-hover:text-gray-900'];
                ?>
                  <a href="<?= site_url($div['slug']) ?>" class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 transition group">
                    <div class="w-8 h-8 rounded-full <?= $colors['bg'] ?> flex items-center justify-center group-hover:bg-white border border-transparent group-hover:border-gray-100">
                      <i data-lucide="<?= e($div['icon']) ?>" class="w-4 h-4 <?= $colors['icon'] ?> <?= $colors['hover'] ?>"></i>
                    </div>
                    <div>
                      <div class="text-sm font-medium text-gray-900 leading-none mb-1"><?= e($div['title']) ?></div>
                      <div class="text-[10px] text-gray-400 uppercase tracking-wider">Division</div>
                    </div>
                  </a>
                <?php endforeach; ?>
                <a href="<?= site_url('skillswap') ?>" class="flex items-center gap-3 p-2 rounded-xl hover:bg-indigo-50 transition group border-t border-gray-50 pt-3">
                  <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center group-hover:bg-white border border-transparent group-hover:border-indigo-100">
                    <i data-lucide="zap" class="w-4 h-4 text-indigo-400 group-hover:text-indigo-600"></i>
                  </div>
                  <div>
                    <div class="text-sm font-medium text-indigo-900 leading-none mb-1">Skillswap</div>
                    <div class="text-[10px] text-indigo-400 uppercase tracking-wider">P2P Learning</div>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <a href="<?= site_url('governance') ?>" class="text-sm font-light transition flex items-center gap-1 <?= current_page() === 'governance' ? 'text-gray-900 active-pearl' : 'text-gray-500 hover:text-gray-900' ?>">
            <i data-lucide="scale" class="w-3.5 h-3.5 text-amber-500"></i> Governance
          </a>

          <a href="<?= site_url('prospectus') ?>" class="text-sm font-light transition flex items-center gap-1 <?= current_page() === 'prospectus' ? 'text-gray-900 active-pearl' : 'text-gray-500 hover:text-gray-900' ?>">
            <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-500"></i> Prospectus
          </a>

          <a href="<?= site_url('founder') ?>" class="text-sm font-light transition flex items-center gap-1 <?= current_page() === 'founder' ? 'text-gray-900 active-pearl' : 'text-gray-500 hover:text-gray-900' ?>">
            <i data-lucide="user-circle" class="w-3.5 h-3.5 text-violet-500"></i> Our Founder
          </a>

          <!-- Member/Auth Logic -->
          <?php if (is_logged_in()): ?>
            <div class="relative dropdown">
              <button class="text-sm font-light text-gray-900 border border-gray-900 px-4 py-2 rounded-full flex items-center gap-2 hover:bg-gray-50 transition">
                <i data-lucide="user" class="w-3.5 h-3.5 text-gray-400"></i> My Account <i data-lucide="chevron-down" class="w-3 h-3"></i>
              </button>
              <div class="dropdown-menu hidden absolute top-full right-0 w-48 bg-white border border-gray-100 rounded-xl shadow-xl p-2 mt-2">
                <a href="<?= site_url('dashboard') ?>" class="flex items-center gap-2 p-2 text-sm font-light text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-xl">
                  <i data-lucide="layout-dashboard" class="w-4 h-4 text-gray-400"></i> Dashboard
                </a>
                <a href="<?= site_url('logout') ?>" class="flex items-center gap-2 p-2 text-sm font-light text-rose-500 hover:bg-rose-50 rounded-xl">
                  <i data-lucide="log-out" class="w-4 h-4 text-gray-400"></i> Logout
                </a>
              </div>
            </div>
          <?php else: ?>
            <a href="<?= site_url('member') ?>" class="text-sm font-light text-gray-900 border border-gray-200 px-4 py-2 rounded-full hover:bg-gray-50 hover:border-gray-900 transition flex items-center gap-2">
              <i data-lucide="user-plus" class="w-3.5 h-3.5 text-indigo-500"></i> Join the Network
            </a>
          <?php endif; ?>
        </div>

        <button type="button" class="md:hidden text-gray-500" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation menu">
          <i data-lucide="menu" class="w-5 h-5 text-gray-500"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden border-t border-gray-100 bg-white">
      <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col gap-4">
        <a href="<?= site_url() ?>" class="text-sm font-light flex items-center gap-2">Home</a>
        <div class="text-[10px] text-gray-400 uppercase tracking-widest mt-2">Ecosystem</div>
        <?php foreach ($divisions as $div): ?>
          <a href="<?= site_url($div['slug']) ?>" class="text-sm font-light flex items-center gap-2 ml-2">
            <i data-lucide="<?= e($div['icon']) ?>" class="w-4 h-4"></i> <?= e($div['title']) ?>
          </a>
        <?php endforeach; ?>
        <a href="<?= site_url('governance') ?>" class="text-sm font-light flex items-center gap-2">Governance</a>
        <a href="<?= site_url('prospectus') ?>" class="text-sm font-light flex items-center gap-2">Prospectus</a>
        <a href="<?= site_url('founder') ?>" class="text-sm font-light flex items-center gap-2">Our Founder</a>
        <a href="<?= site_url(is_logged_in() ? 'dashboard' : 'member') ?>" class="mt-2 inline-flex w-full justify-center items-center gap-2 text-sm font-light text-white bg-gray-900 px-4 py-3 rounded-full">
          <i data-lucide="user" class="w-4 h-4 text-gray-400"></i> <?= is_logged_in() ? 'Dashboard' : 'Join the Network' ?>
        </a>
      </div>
    </div>
  </nav>
