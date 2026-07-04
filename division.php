<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Get slug from URL
$slug = $_GET['slug'] ?? '';

// Fetch division from database
$division = db()->prepare("SELECT * FROM divisions WHERE slug = ?");
$division->execute([$slug]);
$division = $division->fetch();

if (!$division) {
    redirect('index');
}

$content = json_decode($division['content_json'] ?? '{}', true);

render_header(
    e($division['title']) . " — The PearlX",
    e($division['description']),
    'bg-white antialiased'
);

// Division-specific accent colors and gradients
$accents = [
    'capital' => [
        'bg' => 'bg-emerald-50', 
        'text' => 'text-emerald-600', 
        'btn' => 'bg-emerald-600',
        'gradient' => 'from-emerald-100/40 via-white to-white',
        'blob' => 'bg-emerald-400/20'
    ],
    'knowledge' => [
        'bg' => 'bg-amber-50', 
        'text' => 'text-amber-600', 
        'btn' => 'bg-amber-600',
        'gradient' => 'from-amber-100/40 via-white to-white',
        'blob' => 'bg-amber-400/20'
    ],
    'enterprise' => [
        'bg' => 'bg-indigo-50', 
        'text' => 'text-indigo-600', 
        'btn' => 'bg-indigo-600',
        'gradient' => 'from-indigo-100/40 via-white to-white',
        'blob' => 'bg-indigo-400/20'
    ],
    'digital' => [
        'bg' => 'bg-sky-50', 
        'text' => 'text-sky-600', 
        'btn' => 'bg-sky-600',
        'gradient' => 'from-sky-100/40 via-white to-white',
        'blob' => 'bg-sky-400/20'
    ],
    'impact' => [
        'bg' => 'bg-rose-50', 
        'text' => 'text-rose-600', 
        'btn' => 'bg-rose-600',
        'gradient' => 'from-rose-100/40 via-white to-white',
        'blob' => 'bg-rose-400/20'
    ],
];

$accent = $accents[$slug] ?? [
    'bg' => 'bg-gray-50', 
    'text' => 'text-gray-600', 
    'btn' => 'bg-gray-900',
    'gradient' => 'from-gray-100/40 via-white to-white',
    'blob' => 'bg-gray-400/10'
];

$divisionImages = [
    'capital'    => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=1400&fit=crop',
    'knowledge'  => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1400&fit=crop',
    'enterprise' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&fit=crop',
    'digital'    => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1400&fit=crop',
    'impact'     => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=1400&fit=crop',
];
$heroImage = $divisionImages[$slug] ?? null;
?>
  <section id="division-hero" class="group relative min-h-[70vh] flex items-center overflow-hidden">
    <!-- Hero background image -->
    <?php if ($heroImage): ?>
    <div class="absolute inset-0 -z-30">
      <img src="<?= e($heroImage) ?>" alt="<?= e($division['title']) ?>" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-r from-white/85 via-white/60 to-white/10"></div>
    </div>
    <?php endif; ?>
    <!-- Atmospheric Background -->
    <div class="absolute inset-0 bg-gradient-to-b <?= $accent['gradient'] ?> -z-20 <?= $heroImage ? 'opacity-20' : '' ?>"></div>

    <!-- Interactive Mesh Grid + Cursor Brush (shared styles in includes/header.php) -->
    <div class="hero-grid" aria-hidden="true"></div>
    <div class="hero-brush" aria-hidden="true"></div>

    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 relative">
      <div class="max-w-3xl">
        <div class="flex items-center gap-3 mb-8">
          <a href="<?= site_url() ?>" class="text-[10px] font-bold tracking-widest uppercase text-gray-400 hover:text-gray-900 transition">Ecosystem</a>
          <i data-lucide="chevron-right" class="w-3 h-3 text-gray-300"></i>
          <span class="text-[10px] font-bold tracking-widest uppercase <?= $accent['text'] ?>"><?= e($division['title']) ?></span>
        </div>
        
        <h1 class="font-brand text-5xl md:text-7xl font-light tracking-tight text-gray-900 leading-[1] mb-8">
          <?php 
            if (!empty($division['hero_tagline'])) {
                $tagParts = explode('. ', $division['hero_tagline'], 2);
                echo '<span class="block">' . e($tagParts[0]) . '.</span>';
                if (isset($tagParts[1])) {
                    echo '<span class="text-gray-400 block mt-2">' . e($tagParts[1]) . '</span>';
                }
            } else {
                echo e($division['title']) . '.<br><span class="text-gray-400">Scaling Value & Impact.</span>';
            }
          ?>
        </h1>
        
        <p class="text-xl md:text-2xl font-light text-gray-500 leading-relaxed mb-12 max-w-2xl">
          <?= e($division['description']) ?>
        </p>

        <div class="flex flex-wrap gap-5">
          <a href="<?= site_url('submit?slug=' . e($slug)) ?>" class="px-10 py-4 <?= $accent['btn'] ?> text-white text-sm font-medium rounded-lg hover:brightness-110 transition shadow-xl shadow-<?= explode('-', $accent['btn'])[1] ?>/20">
            <?= e($content['cta_text'] ?? 'Connect with ' . $division['title']) ?>
          </a>
          <a href="#pillars" class="px-10 py-4 bg-white/50 backdrop-blur-md border border-gray-200 text-gray-900 text-sm font-medium rounded-lg hover:bg-white transition">
            Explore Programs
          </a>
        </div>
      </div>
    </div>

    <!-- Floating Icon Decoration -->
    <div class="absolute right-0 top-1/4 -translate-y-1/2 opacity-[0.35] pointer-events-none animate-float">
        <span data-lucide="<?= e($division['icon']) ?>" class="block w-[500px] h-[500px] -rotate-12 <?= $accent['text'] ?>"></span>
    </div>
  </section>

  <!-- ────────────────────────────────────────────────────────────────── -->
  <!-- Per-Division Stats Strip                                           -->
  <!-- ────────────────────────────────────────────────────────────────── -->
  <?php
  // Collect live counts for this division. All queries are bounded and safe.
  try {
      $dealsCountStmt = db()->prepare("SELECT COUNT(*) FROM deals WHERE division_slug = ? AND status = 'active'");
      $dealsCountStmt->execute([$slug]);
      $statDeals = (int) $dealsCountStmt->fetchColumn();
  } catch (Throwable $e) { $statDeals = 0; }

  try {
      $resCountStmt = db()->prepare("SELECT COUNT(*) FROM resources WHERE division_slug = ?");
      $resCountStmt->execute([$slug]);
      $statResources = (int) $resCountStmt->fetchColumn();
  } catch (Throwable $e) { $statResources = 0; }

  try {
      $subCountStmt = db()->prepare("SELECT COUNT(*) FROM submissions WHERE division_slug = ?");
      $subCountStmt->execute([$slug]);
      $statSubmissions = (int) $subCountStmt->fetchColumn();
  } catch (Throwable $e) { $statSubmissions = 0; }

  try {
      $statMembersTotal = (int) db()->query("SELECT COUNT(*) FROM members")->fetchColumn();
  } catch (Throwable $e) { $statMembersTotal = 0; }

  $statCards = [
      ['label' => 'Active Deals',      'value' => $statDeals,        'icon' => 'banknote'],
      ['label' => 'Resources',         'value' => $statResources,    'icon' => 'library'],
      ['label' => 'Member Submissions','value' => $statSubmissions,  'icon' => 'send'],
      ['label' => 'Ecosystem Members', 'value' => $statMembersTotal, 'icon' => 'users'],
  ];
  ?>
  <!-- Per-Division Stats Strip -->
  <?php
  $statCards = array_filter([
      $statDeals        > 0 ? ['label' => 'Active Deals',       'value' => $statDeals,        'icon' => 'banknote'] : null,
      $statResources    > 0 ? ['label' => 'Resources',          'value' => $statResources,    'icon' => 'library']  : null,
      $statSubmissions  > 0 ? ['label' => 'Member Submissions', 'value' => $statSubmissions,  'icon' => 'send']     : null,
      $statMembersTotal > 0 ? ['label' => 'Ecosystem Members',  'value' => $statMembersTotal, 'icon' => 'users']    : null,
  ]);
  $cols = count($statCards);
  $gridCols = ['1' => 'grid-cols-1', '2' => 'grid-cols-2', '3' => 'grid-cols-3', '4' => 'grid-cols-2 md:grid-cols-4'][$cols] ?? 'grid-cols-2 md:grid-cols-4';
  ?>
  <section class="relative -mt-10 md:-mt-14 z-10">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="grid <?= $gridCols ?> gap-4 md:gap-6">
        <?php
        $statColors = ['banknote' => 'emerald', 'library' => 'blue', 'send' => 'violet', 'users' => 'indigo'];
        $statLabels = ['banknote' => 'Active', 'library' => 'Available', 'send' => 'Submitted', 'users' => 'Total'];
        foreach ($statCards as $card):
          $color = $statColors[$card['icon']] ?? 'gray';
          $topLabel = $statLabels[$card['icon']] ?? '';
        ?>
          <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-<?= $color ?>-100 hover:-translate-y-0.5 transition-all duration-200 group backdrop-blur-xl">
            <div class="flex items-center justify-between mb-4">
              <div class="w-9 h-9 rounded-xl bg-<?= $color ?>-50 flex items-center justify-center group-hover:bg-<?= $color ?>-100 transition-colors">
                <i data-lucide="<?= e($card['icon']) ?>" class="w-4 h-4 text-<?= $color ?>-500"></i>
              </div>
              <span class="text-[9px] uppercase tracking-widest text-gray-300"><?= $topLabel ?></span>
            </div>
            <div class="text-3xl md:text-4xl font-brand font-light text-gray-900" data-counter="<?= (int) $card['value'] ?>"><?= number_format((int) $card['value']) ?></div>
            <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1"><?= e($card['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Key Pillars - Cinematic Staggered Grid -->
  <?php if (!empty($content['pillars'])): ?>
  <section id="pillars" class="py-24 md:py-32 bg-white scroll-mt-20">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
        <div class="max-w-2xl">
          <h2 class="text-[10px] uppercase tracking-[0.3em] <?= $accent['text'] ?> mb-4 font-bold flex items-center gap-2">
            <span data-lucide="layers" class="w-3 h-3 <?= $accent['text'] ?>"></span> Strategic Architecture
          </h2>
          <h3 class="font-brand text-4xl font-light text-gray-900">Foundational Pillars of the <?= e($division['title']) ?> Division</h3>
        </div>
      </div>

      <?php
      $pillars     = $content['pillars'];
      $pillarCount = count($pillars);
      ?>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($pillars as $i => $pillar):
          $spanFull = ($pillarCount % 3 !== 0 && $pillarCount % 2 !== 0 && $i === $pillarCount - 1);
          $pillarCtaLabel = $pillar['cta_label'] ?? 'Explore this pillar';
          $pillarCtaHref  = $pillar['cta_href']  ?? site_url('submit?slug=' . urlencode($slug));
        ?>
        <div class="<?= $spanFull ? 'md:col-span-3' : '' ?> group p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl <?= $accent['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
              <span data-lucide="<?= e($pillar['icon'] ?? 'box') ?>" class="w-4 h-4 <?= $accent['text'] ?>"></span>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300"><?= sprintf('%02d', $i + 1) ?></span>
          </div>
          <div class="text-base font-medium text-gray-900 mb-2"><?= e($pillar['title']) ?></div>
          <p class="text-sm font-light text-gray-500 leading-relaxed mb-6 flex-1"><?= e($pillar['desc']) ?></p>
          <a href="<?= e($pillarCtaHref) ?>" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest <?= $accent['text'] ?> opacity-60 group-hover:opacity-100 group-hover:gap-3 transition-all self-start">
            <?= e($pillarCtaLabel) ?> <span data-lucide="arrow-right" class="w-3.5 h-3.5"></span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Live Data Integration Section -->
  <?php if ($slug === 'capital'): ?>
    <?php
    $deals = db()->query("SELECT * FROM deals WHERE status = 'active' ORDER BY created_at DESC LIMIT 3")->fetchAll();
    if (!empty($deals)):
    ?>
    <section class="py-24 bg-gray-900 text-white overflow-hidden relative">
      <div class="absolute top-0 right-0 p-20 opacity-30">
        <span data-lucide="gem" class="w-96 h-96 text-emerald-500"></span>
      </div>
      <div class="max-w-6xl mx-auto px-6 lg:px-8 relative">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
          <div>
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-emerald-400 mb-4 font-bold flex items-center gap-2">
              <span data-lucide="activity" class="w-3 h-3 text-emerald-400"></span> Live Opportunities
            </h2>
            <h3 class="font-brand text-4xl font-light">Active Capital Deployments</h3>
          </div>
          <a href="<?= site_url('dashboard') ?>" class="text-sm border-b border-emerald-400/30 pb-1 hover:border-emerald-400 transition flex items-center gap-2">View Investment Portal <span data-lucide="arrow-right" class="w-4 h-4 text-emerald-400"></span></a>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
          <?php foreach ($deals as $deal): ?>
          <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-xl hover:bg-white/10 transition group">
            <div class="flex items-center justify-between mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <span data-lucide="banknote" class="w-5 h-5 text-emerald-400"></span>
                </div>
                <span data-lucide="arrow-up-right" class="w-5 h-5 text-gray-600 group-hover:text-emerald-400 transition"></span>
            </div>
            <h4 class="text-xl font-medium mb-3 group-hover:text-emerald-400 transition"><?= e($deal['title']) ?></h4>
            <p class="text-sm font-light text-white/50 mb-8 line-clamp-2"><?= e($deal['summary'] ?? '') ?></p>
            <div class="pt-6 border-t border-white/10 flex items-center justify-between">
                <div>
                    <div class="text-[10px] uppercase tracking-widest text-white/30 mb-1">Target Raise</div>
                    <div class="text-lg font-brand"><?= e($deal['target_raise']) ?></div>
                </div>
                <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-[10px] font-bold uppercase rounded-full border border-emerald-500/20"><?= e($deal['region']) ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Modular Component Blocks -->
  <section class="py-24 md:py-32 bg-gray-50/50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-20 items-center">
        
        <!-- Left Column: Contextual Feature Blocks -->
        <div>
          <?php if (isset($content['features'])): ?>
            <div class="grid grid-cols-1 gap-4">
              <?php foreach ($content['features'] as $i => $feature): ?>
                <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
                  <div class="flex items-center justify-between mb-4">
                    <div class="w-9 h-9 rounded-xl <?= $accent['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
                      <span data-lucide="<?= e($feature['icon'] ?? 'check') ?>" class="w-4 h-4 <?= $accent['text'] ?>"></span>
                    </div>
                    <span class="text-[9px] uppercase tracking-widest text-gray-300"><?= sprintf('%02d', $i + 1) ?></span>
                  </div>
                  <div class="text-base font-medium text-gray-900 mb-1"><?= e($feature['title']) ?></div>
                  <p class="text-sm font-light text-gray-500 leading-relaxed"><?= e($feature['desc']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php elseif (isset($content['criteria'])): ?>
            <h2 class="text-[10px] uppercase tracking-[0.3em] <?= $accent['text'] ?> mb-6 font-bold flex items-center gap-2">
              <span data-lucide="target" class="w-3 h-3 <?= $accent['text'] ?>"></span> Inclusion Standards
            </h2>
            <h3 class="font-brand text-3xl font-light text-gray-900 mb-6">Strategic Selection Criteria</h3>
            <div class="grid grid-cols-1 gap-4">
              <?php foreach ($content['criteria'] as $i => $item): ?>
                <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
                  <div class="flex items-center justify-between mb-4">
                    <div class="w-9 h-9 rounded-xl <?= $accent['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
                      <span data-lucide="check-circle-2" class="w-4 h-4 <?= $accent['text'] ?>"></span>
                    </div>
                    <span class="text-[9px] uppercase tracking-widest text-gray-300"><?= sprintf('%02d', $i + 1) ?></span>
                  </div>
                  <p class="text-sm font-light text-gray-600 leading-relaxed"><?= e($item) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php elseif (isset($content['stats'])): ?>
            <h2 class="text-[10px] uppercase tracking-[0.3em] <?= $accent['text'] ?> mb-6 font-bold flex items-center gap-2">
              <span data-lucide="trending-up" class="w-3 h-3 <?= $accent['text'] ?>"></span> Impact Metrics
            </h2>
            <div class="grid grid-cols-2 gap-4 mb-8">
              <?php foreach ($content['stats'] as $stat): ?>
                <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-<?= explode('-', $accent['text'])[1] ?>-100 hover:-translate-y-0.5 transition-all duration-200 group">
                  <div class="flex items-center justify-between mb-4">
                    <div class="w-9 h-9 rounded-xl <?= $accent['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
                      <span data-lucide="bar-chart-2" class="w-4 h-4 <?= $accent['text'] ?>"></span>
                    </div>
                  </div>
                  <div class="text-3xl font-brand font-light text-gray-900"><?= e($stat['value']) ?></div>
                  <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1"><?= e($stat['label']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <?php if (isset($content['report'])): ?>
              <a href="#" class="inline-flex items-center gap-3 px-8 py-4 border border-gray-900 text-gray-900 text-sm font-medium rounded-lg hover:bg-gray-900 hover:text-white transition group">
                <?= e($content['report']['title'] ?? 'Download Annual Report') ?>
                <span data-lucide="download" class="w-4 h-4 text-blue-500 group-hover:text-white transition"></span>
              </a>
            <?php endif; ?>
          <?php else: ?>
            <h3 class="font-brand text-4xl font-light text-gray-900 mb-8">Governed by the PearlX Standard</h3>
            <p class="text-lg font-light text-gray-500 leading-relaxed mb-8">
              Every operation within the <?= e($division['title']) ?> division adheres to our proprietary governance framework, ensuring radical transparency and compounding impact for all members.
            </p>
            <div class="flex items-center gap-4 p-6 bg-white rounded-xl border border-gray-100 shadow-sm text-sm font-medium text-gray-900">
                <span data-lucide="shield-check" class="w-6 h-6 text-emerald-500"></span>
                Annual Audited Impact Reporting
            </div>
          <?php endif; ?>
        </div>

        <!-- Right Column: Interactive Blocks / Processes -->
        <div>
          <?php if (isset($content['process'])): ?>
            <h2 class="text-[10px] uppercase tracking-[0.3em] <?= $accent['text'] ?> mb-10 font-bold flex items-center gap-2">
              <span data-lucide="git-branch" class="w-3 h-3 <?= $accent['text'] ?>"></span> Deployment Protocol
            </h2>
            <div class="relative">
              <div class="absolute left-6 top-0 bottom-0 w-[1px] bg-gray-200"></div>
              <div class="space-y-10 relative">
                <?php foreach ($content['process'] as $i => $step): ?>
                  <div class="flex gap-8 group/step">
                    <div class="shrink-0 w-12 h-12 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center text-sm font-bold text-gray-900 relative z-10 transition-all duration-300 group-hover/step:<?= $accent['bg'] ?> group-hover/step:border-transparent group-hover/step:shadow-md group-hover/step:<?= $accent['text'] ?> group-hover/step:scale-110">
                      <?= $i + 1 ?>
                    </div>
                    <div class="pt-2">
                        <h4 class="text-lg font-medium text-gray-900 mb-1 transition-colors group-hover/step:<?= $accent['text'] ?>"><?= is_array($step) ? e($step['title']) : 'Phase ' . ($i + 1) ?></h4>
                        <p class="text-sm font-light text-gray-500 leading-relaxed"><?= is_array($step) ? e($step['desc']) : e($step) ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php elseif ($slug === 'knowledge'): ?>
            <div class="bg-white p-10 md:p-12 rounded-xl border border-gray-100 shadow-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:scale-110 transition-transform duration-700">
                    <span data-lucide="repeat" class="w-48 h-48 text-amber-500"></span>
                </div>
                <h3 class="text-2xl font-medium text-gray-900 mb-6 flex items-center gap-3">
                    <span data-lucide="zap" class="w-6 h-6 text-amber-500"></span> Live Skill Exchange
                </h3>
                <p class="text-gray-500 font-light leading-relaxed mb-10">
                    Join the proprietary peer-to-peer marketplace where members trade expertise to accelerate ecosystem growth.
                </p>
                <div class="space-y-4 mb-10">
                    <?php
                    $recentSkills = db()->query("SELECT * FROM skills ORDER BY created_at DESC LIMIT 4")->fetchAll();
                    foreach ($recentSkills as $rs):
                    ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-transparent hover:border-amber-200 hover:bg-white transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center">
                                <span data-lucide="<?= e($rs['icon']) ?>" class="w-5 h-5 text-amber-600"></span>
                            </div>
                            <span class="text-sm font-medium text-gray-700"><?= e($rs['name']) ?></span>
                        </div>
                        <span class="text-[9px] px-2 py-0.5 bg-amber-100 text-amber-700 font-bold uppercase rounded tracking-wider">Market Active</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?= site_url('skillswap') ?>" class="w-full py-4 bg-gray-900 text-white text-sm font-bold rounded-full hover:bg-gray-800 transition flex items-center justify-center gap-2">
                    Enter Marketplace <span data-lucide="arrow-right" class="w-4 h-4 text-gray-400"></span>
                </a>
            </div>
          <?php else: ?>
            <div class="rounded-xl overflow-hidden shadow-2xl relative group">
              <?php if ($heroImage): ?>
              <img src="<?= e($heroImage) ?>" alt="<?= e($division['title']) ?>" class="w-full h-72 object-cover transition-transform duration-700 group-hover:scale-105">
              <?php endif; ?>
              <div class="bg-gray-900 text-white p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:rotate-12 transition-transform duration-700">
                  <span data-lucide="sparkles" class="w-40 h-40 text-rose-400"></span>
                </div>
                <h3 class="text-2xl font-brand font-light mb-4">The PearlX Advantage</h3>
                <p class="text-sm font-light text-white/70 leading-relaxed mb-8">
                  Integration into the <?= e($division['title']) ?> network provides more than just resources — it grants you access to a curated circle of excellence where every connection is a catalyst for scale.
                </p>
                <a href="<?= site_url('member') ?>" class="inline-flex items-center gap-3 px-6 py-3 bg-white text-gray-900 text-sm font-bold rounded-lg hover:bg-gray-100 transition">
                  Request Membership <span data-lucide="chevron-right" class="w-4 h-4"></span>
                </a>
              </div>
            </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </section>

  <!-- Resources / Assets Section -->
  <?php
  $resources = db()->prepare("SELECT * FROM resources WHERE division_slug = ? ORDER BY created_at DESC");
  $resources->execute([$slug]);
  $resources = $resources->fetchAll();
  if (!empty($resources)):
  ?>
  <section class="py-24 md:py-32 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
        <div class="max-w-xl">
          <h2 class="text-[10px] uppercase tracking-[0.3em] <?= $accent['text'] ?> mb-4 font-bold">Intellectual Capital</h2>
          <h3 class="font-brand text-4xl font-light text-gray-900">Proprietary Research & Strategic Briefs</h3>
        </div>
        <a href="<?= is_logged_in() ? site_url('dashboard?tab=knowledge') : site_url('member') ?>" class="text-xs font-bold text-gray-900 border-b-2 border-gray-900 pb-1 hover:text-gray-500 hover:border-gray-500 transition">Explore Knowledge Base</a>
      </div>
      
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($resources as $res): ?>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl <?= $accent['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
              <span data-lucide="file-text" class="w-4 h-4 <?= $accent['text'] ?>"></span>
            </div>
            <?php if ($res['credit_cost'] > 0): ?>
              <span class="text-[9px] uppercase tracking-widest text-amber-500">P <?= number_format($res['credit_cost'], 0) ?></span>
            <?php else: ?>
              <span class="text-[9px] uppercase tracking-widest text-emerald-500">Free</span>
            <?php endif; ?>
          </div>
          <div class="text-base font-medium text-gray-900 mb-1"><?= e($res['title']) ?></div>
          <p class="text-sm font-light text-gray-400 leading-relaxed mb-6 line-clamp-3 flex-1"><?= e($res['summary']) ?></p>
          <a href="<?= is_logged_in() ? site_url('dashboard?tab=knowledge') : site_url('member') ?>" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest <?= $accent['text'] ?> opacity-60 group-hover:opacity-100 group-hover:gap-3 transition-all self-start">
            Access Asset <span data-lucide="arrow-right" class="w-3.5 h-3.5"></span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Manual Lucide Refresh + Hero Mesh Mouse Tracking + Stat Counters -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }

      // Localize the mouse position to the hero so the mesh reveal and
      // cursor brush track THIS section, not the global body coordinates.
      const hero = document.getElementById('division-hero');
      if (hero) {
        hero.addEventListener('mousemove', function (e) {
          const rect = hero.getBoundingClientRect();
          const pxX = e.clientX - rect.left;
          const pxY = e.clientY - rect.top;
          hero.style.setProperty('--mouse-px-x', pxX + 'px');
          hero.style.setProperty('--mouse-px-y', pxY + 'px');
          hero.style.setProperty('--mouse-x', ((pxX / rect.width) * 100) + '%');
          hero.style.setProperty('--mouse-y', ((pxY / rect.height) * 100) + '%');
        });
      }

      // Animated counters for the stats strip (matches governance.php pattern).
      const counters = document.querySelectorAll('[data-counter]');
      const animate = function (el) {
        const target = parseInt(el.getAttribute('data-counter'), 10) || 0;
        if (target <= 0) { el.textContent = '0'; return; }
        const duration = 1100;
        const start = performance.now();
        const step = function (now) {
          const p = Math.min((now - start) / duration, 1);
          // easeOutCubic
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased).toLocaleString();
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      };
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animate(entry.target);
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.3 });
        counters.forEach(function (el) { io.observe(el); });
      } else {
        counters.forEach(animate);
      }
    });
  </script>

  <!-- Cross-division navigation -->
  <?php
  $otherDivisions = db()->query("SELECT slug, title, icon FROM divisions ORDER BY id")->fetchAll();
  $divAccentText   = ['capital'=>'text-emerald-600','knowledge'=>'text-amber-600','enterprise'=>'text-indigo-600','digital'=>'text-sky-600','impact'=>'text-rose-600'];
  $divAccentBg     = ['capital'=>'bg-emerald-50','knowledge'=>'bg-amber-50','enterprise'=>'bg-indigo-50','digital'=>'bg-sky-50','impact'=>'bg-rose-50'];
  $divHoverBorder  = ['capital'=>'hover:border-emerald-200','knowledge'=>'hover:border-amber-200','enterprise'=>'hover:border-indigo-200','digital'=>'hover:border-sky-200','impact'=>'hover:border-rose-200'];
  $divHoverBg      = ['capital'=>'hover:bg-emerald-50','knowledge'=>'hover:bg-amber-50','enterprise'=>'hover:bg-indigo-50','digital'=>'hover:bg-sky-50','impact'=>'hover:bg-rose-50'];
  ?>
  <section class="border-t border-gray-100 bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <p class="text-[10px] uppercase tracking-widest text-gray-400 mb-8">Explore the Ecosystem</p>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <?php foreach ($otherDivisions as $div): 
          $isCurrent = $div['slug'] === $slug;
          $dText  = $divAccentText[$div['slug']]  ?? 'text-gray-600';
          $dBg    = $divAccentBg[$div['slug']]    ?? 'bg-gray-50';
          $dHoverBorder = $divHoverBorder[$div['slug']] ?? 'hover:border-gray-200';
          $dHoverBg     = $divHoverBg[$div['slug']]     ?? 'hover:bg-gray-50';
        ?>
        <a href="<?= site_url($div['slug']) ?>"
          class="flex flex-col items-center gap-3 p-5 rounded-xl border transition-all
            <?= $isCurrent ? 'border-gray-900 bg-gray-900 text-white' : "border-gray-100 $dHoverBorder $dHoverBg" ?>">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center <?= $isCurrent ? 'bg-white/10' : $dBg ?>">
            <i data-lucide="<?= e($div['icon']) ?>" class="w-5 h-5 <?= $isCurrent ? 'text-white' : $dText ?>"></i>
          </div>
          <span class="text-xs font-medium <?= $isCurrent ? 'text-white' : 'text-gray-700' ?>"><?= e($div['title']) ?></span>
          <?php if ($isCurrent): ?>
            <span class="text-[9px] text-white/50 uppercase tracking-widest">Current</span>
          <?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <style>html { scroll-behavior: smooth; }</style>

<?php render_footer(); ?>

