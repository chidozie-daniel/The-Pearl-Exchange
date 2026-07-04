<?php
require_once __DIR__ . '/includes/bootstrap.php';

render_header(
    'Founding Member Prospectus — The PearlX',
    'Request the Founding Member Prospectus to understand our architecture, governance, and how to join as an early architect of the network.',
    'bg-white antialiased pearlx-glow'
);
?>

  <!-- Hero Section -->
  <section id="hero" class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10">
      <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1600&auto=format&fit=crop" alt="Strategic planning" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-r from-white/90 via-white/70 to-white/10"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-16 pb-24 relative">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-50 border border-gray-100 text-gray-400 text-[10px] font-medium tracking-[0.2em] uppercase mb-8">
          <span class="w-1.5 h-1.5 bg-gray-300 rounded-full animate-pulse"></span>
          Official Prospectus Document
        </div>
        <h1 class="font-brand text-5xl md:text-6xl lg:text-7xl font-light text-gray-900 leading-[1.1] tracking-tight mb-8 max-w-3xl">
          Building systems that <span class="text-gray-600">create, multiply, and protect</span> wealth.
        </h1>
        <p class="text-xl text-gray-800 leading-relaxed mb-10 max-w-2xl font-light">
          The PearlX is a hybrid corporate–impact network connecting knowledge, capital, innovation, and people into a trusted value-creation ecosystem.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
          <a href="#prospectus-form" class="px-8 py-4 bg-gray-900 text-white hover:bg-gray-800 transition-all font-light text-sm tracking-wide rounded-lg flex items-center justify-center gap-2 shadow-lg shadow-gray-200/50">
            Request the Prospectus <i data-lucide="arrow-down" class="w-4 h-4"></i>
          </a>
          <a href="<?= site_url('governance') ?>" class="px-8 py-4 bg-white/80 border border-gray-300 text-gray-700 hover:border-gray-900 hover:text-gray-900 transition-all font-light text-sm tracking-wide rounded-lg flex items-center justify-center gap-2">
            View Governance Model
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- The Value Loop -->
  <section class="py-24 px-6 lg:px-8 border-t border-gray-100 bg-gray-50 relative overflow-hidden">
    <div class="absolute inset-0 -z-10 opacity-[0.03]" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 28px 28px;"></div>
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <div class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-4">How Value Compounds</div>
        <h2 class="font-brand text-4xl font-light text-gray-900 tracking-tight">
          The Value Creation Loop
        </h2>
        <p class="text-gray-500 mt-4 max-w-2xl mx-auto font-light">
          A systemic approach to compounding wealth by integrating the entire development lifecycle.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-0">
        <?php
        $steps = [
            ['title' => 'Identify', 'desc' => 'Sourcing talent and ideas with generational potential.', 'icon' => 'search', 'color' => 'indigo'],
            ['title' => 'Apply', 'desc' => 'Applying skills and knowledge to create tangible value.', 'icon' => 'brain', 'color' => 'amber'],
            ['title' => 'Deploy', 'desc' => 'Deploying capital intelligently into high-conviction ventures.', 'icon' => 'banknote', 'color' => 'emerald'],
            ['title' => 'Scale', 'desc' => 'Scaling enterprises through shared infrastructure and network access.', 'icon' => 'trending-up', 'color' => 'blue'],
            ['title' => 'Reinvest', 'desc' => 'Reinvesting returns into the next generation of the ecosystem.', 'icon' => 'refresh-cw', 'color' => 'rose'],
            ['title' => 'Compound', 'desc' => 'Network wealth compounds as the loop accelerates over time.', 'icon' => 'circle-dollar-sign', 'color' => 'purple'],
        ];
        $colorMap = ['indigo'=>'#818cf8','amber'=>'#fbbf24','emerald'=>'#34d399','blue'=>'#60a5fa','rose'=>'#fb7185','purple'=>'#c084fc'];
        $total = count($steps);
        foreach ($steps as $i => $step):
            $isLastInRow2 = ($i === 2); // last in first row of 3
            $isLast = ($i === $total - 1);
        ?>
        <div class="relative">
          <!-- Connector line (right side, not on last in each row or last overall) -->
          <?php if (!$isLast && ($i % 3 !== 2)): ?>
          <div class="hidden lg:block absolute top-10 right-0 w-8 h-px bg-gray-200 z-10 translate-x-4"></div>
          <?php endif; ?>
          <div class="bg-white m-4 p-8 rounded-xl border border-gray-100 border-l-4 hover-card group transition-all duration-300 hover:-translate-y-1" style="border-left-color: transparent;" onmouseenter="this.style.borderLeftColor='<?= $colorMap[$step['color']] ?>';" onmouseleave="this.style.borderLeftColor='transparent';">
            <div class="flex items-center justify-between mb-6">
              <div class="w-12 h-12 rounded-xl bg-<?= $step['color'] ?>-50 flex items-center justify-center group-hover:bg-<?= $step['color'] ?>-500 transition-colors">
                <i data-lucide="<?= $step['icon'] ?>" class="w-6 h-6 text-<?= $step['color'] ?>-500 group-hover:text-white transition-colors"></i>
              </div>
              <span class="text-4xl font-brand font-light text-<?= $step['color'] ?>-100 group-hover:text-<?= $step['color'] ?>-200 transition-colors">0<?= $i + 1 ?></span>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-3"><?= $step['title'] ?></h3>
            <p class="text-sm text-gray-500 leading-relaxed font-light"><?= $step['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Loop closed indicator -->
      <div class="flex items-center justify-center gap-3 mt-8 text-gray-400">
        <div class="w-16 h-px bg-gray-200"></div>
        <i data-lucide="refresh-cw" class="w-4 h-4 text-sky-500"></i>
        <span class="text-xs uppercase tracking-widest font-light">The loop repeats &mdash; wealth compounds</span>
        <div class="w-16 h-px bg-gray-200"></div>
      </div>
    </div>
  </section>

  <!-- Divisions -->
  <section class="py-24 px-6 lg:px-8 border-t border-gray-100">
    <div class="max-w-7xl mx-auto">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <div class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-6 flex items-center justify-center gap-4">
          <span class="w-12 h-[1px] bg-gray-200"></span> The Five Pillars
        </div>
        <h2 class="font-brand text-4xl md:text-5xl font-light text-gray-900 leading-tight mb-6">
          Five Divisions.<br><span class="text-gray-400">One Ecosystem.</span>
        </h2>
        <p class="text-lg font-light text-gray-500 leading-relaxed">
          Each division operates independently while contributing to the collective value of the network.
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $divisions = db()->query("SELECT * FROM divisions")->fetchAll();
        $divAccents = ['capital' => 'text-emerald-500', 'knowledge' => 'text-amber-500', 'enterprise' => 'text-indigo-500', 'digital' => 'text-sky-500', 'impact' => 'text-rose-500'];
        $divBgs = ['capital' => 'bg-emerald-50', 'knowledge' => 'bg-amber-50', 'enterprise' => 'bg-indigo-50', 'digital' => 'bg-sky-50', 'impact' => 'bg-rose-50'];
        $divBorders = ['capital' => 'border-emerald-200', 'knowledge' => 'border-amber-200', 'enterprise' => 'border-indigo-200', 'digital' => 'border-sky-200', 'impact' => 'border-rose-200'];
        foreach ($divisions as $div):
        ?>
        <a href="<?= site_url($div['slug']) ?>" class="group bg-white border border-gray-100 rounded-2xl p-6 hover:shadow-lg hover:<?= $divBorders[$div['slug']] ?? 'border-gray-200' ?> transition-all duration-300">
          <div class="w-14 h-14 rounded-xl <?= $divBgs[$div['slug']] ?? 'bg-gray-50' ?> flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
            <i data-lucide="<?= e($div['icon']) ?>" class="w-7 h-7 <?= $divAccents[$div['slug']] ?? 'text-gray-400' ?>"></i>
          </div>
          <h4 class="text-lg font-medium text-gray-900 mb-2"><?= e($div['title']) ?></h4>
          <p class="text-sm text-gray-500 font-light leading-relaxed mb-4"><?= e($div['description']) ?></p>
          <div class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-400 group-hover:text-gray-900 group-hover:gap-3 transition-all">
            Explore <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-gray-400"></i>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
  </section>

  <!-- Lead Form -->
  <section id="prospectus-form" class="py-16 md:py-24 px-6 lg:px-8 border-t border-gray-100 bg-gray-800 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="https://images.unsplash.com/photo-1560179707-f14e90ef3623?q=80&w=2073&auto=format&fit=crop" alt="" class="w-full h-full object-cover opacity-10">
      <div class="absolute inset-0 bg-gray-800/80"></div>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-16 items-center relative z-10">
      <div class="text-white">
        <h2 class="font-brand text-4xl font-light leading-tight mb-8">
          Ready to join the<br><span class="text-gray-400">architects of value?</span>
        </h2>
        <p class="text-lg text-gray-400 font-light leading-relaxed mb-12">
          The Founding Member Prospectus is a confidential document detailing our governance, investment thesis, and the legal framework that secures our legacy.
        </p>
        <div class="space-y-3">
          <div class="flex items-center gap-3 px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-sm text-gray-300">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i> Full Architecture & Roadmap
          </div>
          <div class="flex items-center gap-3 px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-sm text-gray-300">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i> Membership Class Rights
          </div>
          <div class="flex items-center gap-3 px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-sm text-gray-300">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i> Capital Deployment Strategy
          </div>
        </div>
      </div>

      <div class="bg-white p-6 md:p-10 rounded-xl shadow-2xl">
        <?php if ($success = get_flash('success')): ?>
          <div class="bg-emerald-50 text-emerald-600 text-sm p-6 rounded-xl mb-8 border border-emerald-100 flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i> <?= e($success) ?>
          </div>
        <?php elseif ($error = get_flash('error')): ?>
          <div class="bg-rose-50 text-rose-600 text-sm p-6 rounded-xl mb-8 border border-rose-100 flex items-center gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-500"></i> <?= e($error) ?>
          </div>
        <?php endif; ?>

        <div class="mb-6">
          <h3 class="text-lg font-medium text-gray-900">Request Access</h3>
          <p class="text-xs text-gray-400 font-light mt-1">Complete the form below and we'll be in touch.</p>
        </div>

        <form action="<?= site_url('prospectus-action') ?>" method="POST" class="space-y-6">
          <?= csrf_field() ?>
          <div class="space-y-1">
            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-1">Full Name</label>
            <input type="text" name="full_name" required placeholder="John Doe" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-900 focus:ring-2 focus:ring-gray-900/10 transition">
          </div>
          <div class="space-y-1">
            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-1">Email Address</label>
            <input type="email" name="email" required placeholder="john@example.com" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-900 focus:ring-2 focus:ring-gray-900/10 transition">
          </div>
          <div class="space-y-1">
            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-1">Organization / Affiliation</label>
            <input type="text" name="organization" placeholder="Optional" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-900 focus:ring-2 focus:ring-gray-900/10 transition">
          </div>
          <div class="space-y-1">
            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-1">Area of Interest</label>
            <div class="relative">
              <select name="interest" class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-900 focus:ring-2 focus:ring-gray-900/10 transition appearance-none">
                <option value="Founding Partnership">Founding Partnership</option>
                <option value="Investment">Investment</option>
                <option value="Entrepreneurship">Entrepreneurship</option>
                <option value="Professional Contribution">Professional Contribution</option>
                <option value="Research & Innovation">Research & Innovation</option>
                <option value="General Inquiry">General Inquiry</option>
              </select>
              <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
              </div>
            </div>
          </div>
          <button type="submit" class="w-full py-4 bg-gray-900 text-white text-sm font-light rounded-lg hover:bg-gray-700 transition-all flex items-center justify-center gap-2">
            Request the Prospectus <i data-lucide="send" class="w-4 h-4 text-sky-500"></i>
          </button>
          <p class="text-[10px] text-gray-400 text-center mt-6 uppercase tracking-wider flex items-center justify-center gap-1.5">
            <i data-lucide="lock" class="w-3 h-3 text-emerald-500"></i> All information is treated with strict confidentiality.
          </p>
        </form>
      </div>
    </div>
  </section>

<?php render_footer(); ?>
