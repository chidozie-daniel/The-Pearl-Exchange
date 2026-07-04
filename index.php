<?php
require_once __DIR__ . '/includes/bootstrap.php';

render_header(
    'The PearlX — Creating Value. Compounding Wealth.',
    'A hybrid corporate&ndash;impact network connecting knowledge, capital, innovation, and people into a trusted value-creation ecosystem.',
    'bg-white antialiased pearlx-glow'
);
?>

  <!-- Hero -->
  <section id="hero" class="relative overflow-hidden">
    <!-- Background image -->
    <div class="absolute inset-0 -z-20">
      <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=1600&fit=crop" alt="" class="w-full h-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-gradient-to-r from-white/85 via-white/70 to-white/20"></div>
    </div>

    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-8 md:py-12 lg:py-16 relative">
      <div class="grid lg:grid-cols-5 gap-8 lg:gap-12 items-center">
      
      <!-- Hero text content (left 3 columns) -->
      <div class="lg:col-span-5">
        
        <!-- Welcome badge / icon -->
        <div class="flex items-center gap-2 mb-6">
          <div class="w-8 h-px bg-gray-400" aria-hidden="true"></div>
          <i data-lucide="handshake" class="w-4 h-4 text-sky-500" aria-hidden="true"></i>
          <span class="text-xs font-medium tracking-wider uppercase text-gray-700">Welcome to the trusted network</span>
        </div>
        
        <!-- Tagline -->
        <h1 class="font-brand text-4xl md:text-5xl lg:text-6xl font-light tracking-[-0.02em] text-gray-900 leading-[1.2] mb-6">
          Creating Value.<br>
          Compounding Wealth.<br>
          <span class="text-gray-600">Empowering Futures.</span>
        </h1>
        
        <!-- Purpose statement -->
        <p class="text-lg md:text-xl font-light text-gray-800 leading-relaxed max-w-xl mb-10">
          A hybrid corporate&ndash;impact network connecting knowledge, capital, innovation, and people into a trusted value-creation ecosystem.
        </p>
        
        <!-- Primary CTA with icons -->
        <div class="flex flex-col sm:flex-row gap-3 mb-12">
          <a href="<?= site_url('member') ?>" class="group flex items-center gap-3 px-8 py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
              <i data-lucide="shell" class="w-3.5 h-3.5 text-white" aria-hidden="true"></i>
            </div>
            Join the Network
          </a>
          <a href="<?= site_url('prospectus') ?>" class="group flex items-center gap-3 px-8 py-3.5 bg-white border border-gray-200 text-gray-800 text-sm font-light rounded-xl hover:border-gray-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center group-hover:bg-gray-100 transition-colors">
              <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-500" aria-hidden="true"></i>
            </div>
            View Prospectus
          </a>
        </div>
        <!-- Trust signals -->
        <div class="flex flex-wrap gap-x-8 gap-y-3 pt-4 border-t border-gray-300">
          <span class="text-sm text-gray-700 font-medium flex items-center gap-1.5">
            <i data-lucide="badge-check" class="w-4 h-4 text-emerald-500" aria-hidden="true"></i> Registered Legal Entity
          </span>
          <span class="text-sm text-gray-700 font-medium flex items-center gap-1.5">
            <i data-lucide="clipboard-check" class="w-4 h-4 text-blue-500" aria-hidden="true"></i> Audited Financials
          </span>
          <span class="text-sm text-gray-700 font-medium flex items-center gap-1.5">
            <i data-lucide="shield-check" class="w-4 h-4 text-violet-500" aria-hidden="true"></i> Clear Compliance Framework
          </span>
        </div>        
      </div>

      <?php /* Hero Card (right 2 columns, desktop only) — commented out
      <div class="hidden lg:block lg:col-span-2 relative">
        
        <!-- Floating Trust Card 1: Global Reach -->
        <div class="absolute -top-6 -left-12 z-20 bg-white/90 backdrop-blur-md p-4 rounded-xl shadow-lg border border-gray-100 animate-float">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center">
              <i data-lucide="globe" class="w-5 h-5 text-indigo-500"></i>
            </div>
            <div>
              <div class="text-[10px] font-light text-gray-400 uppercase tracking-widest">Global Reach</div>
              <div class="text-sm font-brand font-medium text-gray-900">15+ Countries</div>
            </div>
          </div>
        </div>

        <!-- Floating Trust Card 2: Compliance -->
        <div class="absolute -bottom-6 -right-6 z-20 bg-white/90 backdrop-blur-md p-4 rounded-xl shadow-lg border border-gray-100 animate-float-delayed">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center">
              <i data-lucide="shield-check" class="w-5 h-5 text-emerald-500"></i>
            </div>
            <div>
              <div class="text-[10px] font-light text-gray-400 uppercase tracking-widest">Compliance</div>
              <div class="text-sm font-brand font-medium text-gray-900">100% Verified</div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-2xl relative z-10 group">
          <div class="overflow-hidden h-64">
            <img 
              src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&h=750&fit=crop" 
              alt="Professional team collaborating around a table with documents and laptops" 
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
              loading="lazy"
            >
          </div>
          <div class="p-8">
            <div class="flex items-center gap-2 mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
              <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-light tracking-wider uppercase rounded-full border border-emerald-100/50">
                Trusted Network
              </span>
            </div>
            <h3 class="font-brand text-xl font-light text-gray-900 mb-3 tracking-tight group-hover:text-emerald-600 transition-colors duration-500">Where vision meets execution</h3>
            <p class="text-sm font-light text-gray-500 leading-relaxed mb-6 group-hover:text-gray-700 transition-colors duration-500">
              Join a curated ecosystem of founders, investors, and experts building enduring value together.
            </p>
            <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
              <div class="flex -space-x-2" aria-hidden="true">
                <div class="w-7 h-7 rounded-full bg-indigo-100 border-2 border-white flex items-center justify-center">
                  <i data-lucide="user" class="w-3.5 h-3.5 text-indigo-500"></i>
                </div>
                <div class="w-7 h-7 rounded-full bg-emerald-100 border-2 border-white flex items-center justify-center">
                  <i data-lucide="user" class="w-3.5 h-3.5 text-emerald-500"></i>
                </div>
                <div class="w-7 h-7 rounded-full bg-amber-100 border-2 border-white flex items-center justify-center">
                  <i data-lucide="user" class="w-3.5 h-3.5 text-amber-500"></i>
                </div>
              </div>
              <span class="text-xs font-light text-gray-400">500+ members and growing</span>
            </div>
          </div>
        </div>
      </div>
      */ ?>
      
      </div><!-- end grid -->
    </div><!-- end max-w container -->
    </div><!-- end section inner -->
  </section>

  <!-- Stats / Credibility Strip -->
  <section class="bg-gray-100 border-y border-gray-200">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
              <i data-lucide="users" class="w-4 h-4 text-indigo-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Network</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900">500+</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Verified Members</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
              <i data-lucide="globe" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Global</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900">15+</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Countries</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
              <i data-lucide="layers" class="w-4 h-4 text-amber-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Ecosystem</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900">5</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Divisions</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-violet-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center group-hover:bg-violet-100 transition-colors">
              <i data-lucide="calendar" class="w-4 h-4 text-violet-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Since</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900">2026</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Founded</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Five Divisions - Cinematic Staggered Grid -->
  <section class="border-t border-gray-900 relative overflow-hidden">
    <!-- Background image -->
    <div class="absolute inset-0 -z-10">
      <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=1600&fit=crop" alt="" class="w-full h-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-gray-900/85"></div>
    </div>
    
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-24 md:py-32 relative">
      
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16 lg:mb-24">
        <div class="max-w-2xl">
          <h2 class="text-[10px] uppercase tracking-[0.4em] text-white/40 mb-6 flex items-center gap-4">
            <span class="w-12 h-[1px] bg-white/20"></span> The Pillars of Exchange
          </h2>
          <h3 class="font-brand text-4xl md:text-5xl font-light text-white leading-[1.1]">
            A multi-dimensional ecosystem <br><span class="text-white/40">designed for compound impact.</span>
          </h3>
        </div>
        <div class="hidden md:block">
          <i data-lucide="layers-2" class="w-12 h-12 text-white/10"></i>
        </div>
      </div>
      
            <?php
        $divisions = db()->query("SELECT * FROM divisions")->fetchAll();
        $images = [
            'capital' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop',
            'knowledge' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format&fit=crop',
            'enterprise' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2070&auto=format&fit=crop',
            'digital' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2072&auto=format&fit=crop',
            'impact' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=2070&auto=format&fit=crop'
        ];
        $topCards    = ['capital', 'knowledge'];
        $bottomCards = ['enterprise', 'digital', 'impact'];
        $gridClasses = [
            'capital'    => 'md:col-span-7 h-[400px] md:h-[500px] rounded-2xl',
            'knowledge'  => 'md:col-span-5 h-[400px] md:h-[500px] rounded-2xl',
            'enterprise' => 'h-[400px] md:h-[600px] rounded-xl',
            'digital'    => 'h-[400px] md:h-[600px] rounded-xl',
            'impact'     => 'h-[400px] md:h-[600px] rounded-xl',
        ];
        $divisionMap = [];
        foreach ($divisions as $d) $divisionMap[$d['slug']] = $d;
      ?>

      <!-- Top row: Capital + Knowledge -->
      <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-14 mb-10 lg:mb-14">
        <?php foreach ($topCards as $slug):
          $division = $divisionMap[$slug] ?? null; if (!$division) continue;
          $img = $images[$slug]; $span = $gridClasses[$slug]; ?>
        <a href="<?= site_url($division['slug']) ?>" class="<?= $span ?> group relative overflow-hidden shadow-2xl shadow-gray-200/50 flex flex-col justify-end transition-all duration-700 hover:scale-[1.01] hover:shadow-gray-300">
          <div class="absolute inset-0 z-0">
            <img src="<?= $img ?>" alt="<?= e($division['title']) ?>" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 group-hover:rotate-1">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
          </div>
          <div class="relative z-10 p-8 md:p-10 w-full">
            <div class="backdrop-blur-md bg-white/5 border border-white/10 rounded-lg p-6 md:p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                <div class="flex items-center gap-4 mb-4">
                    <?php
                    $iconColors = [
                        'capital' => 'bg-emerald-500/20 border-emerald-400/30',
                        'knowledge' => 'bg-amber-500/20 border-amber-400/30',
                        'enterprise' => 'bg-indigo-500/20 border-indigo-400/30',
                        'digital' => 'bg-sky-500/20 border-sky-400/30',
                        'impact' => 'bg-rose-500/20 border-rose-400/30'
                    ];
                    $colorClass = $iconColors[$division['slug']] ?? 'bg-white/10 border-white/20';
                    ?>
                    <div class="w-10 h-10 rounded-full <?= $colorClass ?> border flex items-center justify-center text-white backdrop-blur-sm">
                        <i data-lucide="<?= e($division['icon']) ?>" class="w-5 h-5"></i>
                    </div>
                    <div class="text-[10px] font-bold text-white/50 uppercase tracking-[0.3em]">Division</div>
                </div>
                <h4 class="font-brand text-2xl md:text-3xl font-light text-white mb-3"><?= e($division['title']) ?></h4>
                <p class="text-sm font-light text-white/60 leading-relaxed mb-6 line-clamp-2"><?= e($division['description']) ?></p>
                <div class="flex items-center gap-2 text-[10px] font-bold text-white uppercase tracking-widest group-hover:gap-4 transition-all duration-300">
                    Enter Division <i data-lucide="arrow-right" class="w-4 h-4 text-white"></i>
                </div>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>

      <!-- Bottom row: Enterprise + Digital + Impact -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <?php foreach ($bottomCards as $slug):
          $division = $divisionMap[$slug] ?? null; if (!$division) continue;
          $img = $images[$slug]; $span = $gridClasses[$slug]; ?>
        <a href="<?= site_url($division['slug']) ?>" class="<?= $span ?> group relative overflow-hidden shadow-2xl shadow-gray-200/50 flex flex-col justify-end transition-all duration-700 hover:scale-[1.01] hover:shadow-gray-300">
          <div class="absolute inset-0 z-0">
            <img src="<?= $img ?>" alt="<?= e($division['title']) ?>" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 group-hover:rotate-1">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
          </div>
          <div class="relative z-10 p-8 md:p-10 w-full">
            <div class="backdrop-blur-md bg-white/5 border border-white/10 rounded-lg p-6 md:p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                <div class="flex items-center gap-4 mb-4">
                    <?php
                    $iconColors = [
                        'capital' => 'bg-emerald-500/20 border-emerald-400/30',
                        'knowledge' => 'bg-amber-500/20 border-amber-400/30',
                        'enterprise' => 'bg-indigo-500/20 border-indigo-400/30',
                        'digital' => 'bg-sky-500/20 border-sky-400/30',
                        'impact' => 'bg-rose-500/20 border-rose-400/30'
                    ];
                    $colorClass = $iconColors[$division['slug']] ?? 'bg-white/10 border-white/20';
                    ?>
                    <div class="w-10 h-10 rounded-full <?= $colorClass ?> border flex items-center justify-center text-white backdrop-blur-sm">
                        <i data-lucide="<?= e($division['icon']) ?>" class="w-5 h-5"></i>
                    </div>
                    <div class="text-[10px] font-bold text-white/50 uppercase tracking-[0.3em]">Division</div>
                </div>
                <h4 class="font-brand text-2xl md:text-3xl font-light text-white mb-3"><?= e($division['title']) ?></h4>
                <p class="text-sm font-light text-white/60 leading-relaxed mb-6 line-clamp-2"><?= e($division['description']) ?></p>
                <div class="flex items-center gap-2 text-[10px] font-bold text-white uppercase tracking-widest group-hover:gap-4 transition-all duration-300">
                    Enter Division <i data-lucide="arrow-right" class="w-4 h-4 text-white"></i>
                </div>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section class="border-t border-gray-100 bg-gray-50/50 relative overflow-hidden">
    <!-- Decorative background accents -->
    <div class="absolute top-20 left-10 w-96 h-96 bg-amber-400/5 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-20 right-10 w-[500px] h-[500px] bg-violet-400/5 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-400/3 rounded-full blur-3xl" aria-hidden="true"></div>
    
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-24 md:py-32 relative z-10">
      
      <div class="text-center max-w-3xl mx-auto mb-20 lg:mb-28">
        <h2 class="text-[10px] uppercase tracking-[0.4em] text-gray-400 mb-6 flex items-center justify-center gap-4">
          <span class="w-12 h-[1px] bg-gray-200"></span> Foundation of Trust
        </h2>
        <h3 class="font-brand text-4xl md:text-5xl font-light text-gray-900 leading-tight mb-8">
            Built on institutional integrity <br><span class="text-gray-400">and radical transparency.</span>
        </h3>
        <p class="text-lg font-light text-gray-500 leading-relaxed">
            Every structure within the The PearlX is independently audited, legally registered, and built to withstand institutional scrutiny.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-12 lg:gap-20 items-start">

        <!-- Trust Pillars Left (timeline) -->
        <div class="relative">

          <div class="space-y-4">
            <!-- Card 1 -->
            <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                  <i data-lucide="gavel" class="w-4 h-4 text-amber-500"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-gray-300">Since 2026</span>
              </div>
              <div class="text-xl font-brand font-light text-gray-900 mb-1">Audited Governance</div>
              <p class="text-sm font-light text-gray-500 leading-relaxed">Our Board of Trustees oversees every facet of the network, from capital deployment to innovation vetting, ensuring 100% alignment with international legal standards.</p>
            </div>

            <!-- Card 2 -->
            <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-violet-100 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center group-hover:bg-violet-100 transition-colors">
                  <i data-lucide="shield-check" class="w-4 h-4 text-violet-500"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-gray-300">ISO Aligned</span>
              </div>
              <div class="text-xl font-brand font-light text-gray-900 mb-1">Compliance Framework</div>
              <p class="text-sm font-light text-gray-500 leading-relaxed">Rigorous KYC/AML verification for all institutional members and partners ensures the integrity of the ecosystem remains uncompromised.</p>
            </div>

            <!-- Card 3 -->
            <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                  <i data-lucide="bar-chart-3" class="w-4 h-4 text-emerald-500"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-gray-300">Annual Report</span>
              </div>
              <div class="text-xl font-brand font-light text-gray-900 mb-1">Verified Impact</div>
              <p class="text-sm font-light text-gray-500 leading-relaxed">Impact measurement isn't just a metric; it's our core product. Our annual reports provide audited transparency on social and financial outcomes.</p>
            </div>
          </div>
        </div>

        <!-- Trust Visual Right -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <!-- Stats section -->
          <div class="p-10">
            <div class="grid grid-cols-2 gap-6">
              <div class="p-5 bg-emerald-50 rounded-xl border border-emerald-100 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                  </div>
                  <span class="text-[9px] uppercase tracking-widest text-emerald-400">Audits</span>
                </div>
                <div class="text-3xl font-brand font-light text-emerald-700 mb-1">100%</div>
                <div class="text-[10px] text-emerald-600 uppercase tracking-widest font-medium">Verified Audits</div>
              </div>
              <div class="p-5 bg-violet-50 rounded-xl border border-violet-100 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-9 h-9 rounded-xl bg-violet-100 flex items-center justify-center group-hover:bg-violet-200 transition-colors">
                    <i data-lucide="check-circle" class="w-4 h-4 text-violet-600"></i>
                  </div>
                  <span class="text-[9px] uppercase tracking-widest text-violet-400">Compliance</span>
                </div>
                <div class="text-3xl font-brand font-light text-violet-700 mb-1">Zero</div>
                <div class="text-[10px] text-violet-600 uppercase tracking-widest font-medium">Compliance Lapses</div>
              </div>
              <div class="p-5 bg-amber-50 rounded-xl border border-amber-100 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                    <i data-lucide="users" class="w-4 h-4 text-amber-600"></i>
                  </div>
                  <span class="text-[9px] uppercase tracking-widest text-amber-400">Auditors</span>
                </div>
                <div class="text-3xl font-brand font-light text-amber-700 mb-1">3+</div>
                <div class="text-[10px] text-amber-600 uppercase tracking-widest font-medium">Independent Auditors</div>
              </div>
              <div class="p-5 bg-blue-50 rounded-xl border border-blue-100 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                    <i data-lucide="globe" class="w-4 h-4 text-blue-600"></i>
                  </div>
                  <span class="text-[9px] uppercase tracking-widest text-blue-400">Global</span>
                </div>
                <div class="text-3xl font-brand font-light text-blue-700 mb-1">15+</div>
                <div class="text-[10px] text-blue-600 uppercase tracking-widest font-medium">Jurisdictions Covered</div>
              </div>
            </div>
            <!-- CTA -->
            <a href="<?= site_url('prospectus') ?>" class="mt-8 flex items-center justify-center gap-2 w-full py-3 border border-gray-200 rounded-xl text-sm font-light text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition">
              <i data-lucide="file-text" class="w-4 h-4 text-blue-500"></i> View Compliance Prospectus
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Value Creation & Revenue - Cinematic Dashboard Style -->
  <section class="border-t border-gray-100 bg-[#F4F6FA] relative overflow-hidden">
    <!-- Decorative Grid Overlay -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-24 md:py-32 relative">
      <div class="grid lg:grid-cols-2 gap-20 lg:gap-32 items-center">
        
        <!-- Left: The Value Loop -->
        <div>
          <h2 class="text-[10px] uppercase tracking-[0.4em] text-gray-400 mb-8 flex items-center gap-4">
            <span class="w-12 h-[1px] bg-gray-200"></span> The Engine of Growth
          </h2>
          <h3 class="font-brand text-4xl font-light text-gray-900 leading-tight mb-12">
            A self-sustaining loop of <br><span class="text-gray-400">knowledge and capital.</span>
          </h3>
          
          <div class="mb-8 rounded-xl overflow-hidden h-48 relative group">
            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=2070&auto=format&fit=crop" alt="Team collaborating" class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-white/60 to-transparent"></div>
          </div>
          <div class="space-y-4 relative">
            <!-- Connecting Line -->
            <div class="absolute left-6 top-8 bottom-8 w-px bg-gradient-to-b from-gray-100 via-gray-300 to-gray-100"></div>
            
            <?php
            $loopSteps = [
                ['label' => 'Identification', 'title' => 'Talent & ideas identified', 'icon' => 'search', 'color' => 'indigo'],
                ['label' => 'Application', 'title' => 'Skills and knowledge applied', 'icon' => 'zap', 'color' => 'amber'],
                ['label' => 'Deployment', 'title' => 'Capital deployed intelligently', 'icon' => 'banknote', 'color' => 'emerald'],
                ['label' => 'Scaling', 'title' => 'Enterprises scaled', 'icon' => 'trending-up', 'color' => 'blue'],
                ['label' => 'Reinvestment', 'title' => 'Returns reinvested', 'icon' => 'refresh-cw', 'color' => 'rose'],
                ['label' => 'Compounding', 'title' => 'Network wealth compounds', 'icon' => 'coins', 'color' => 'purple']
            ];
            foreach ($loopSteps as $i => $step):
            ?>
            <div class="flex items-center gap-6 p-6 rounded-xl bg-white border border-gray-50 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-x-2 group relative z-10">
            
              <div class="w-12 h-12 rounded-lg bg-<?= $step['color'] ?>-50 flex items-center justify-center text-<?= $step['color'] ?>-600 transition-transform group-hover:scale-110">
                <i data-lucide="<?= $step['icon'] ?>" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-[9px] uppercase tracking-widest text-gray-400 mb-1">Step <?= $i + 1 ?> &middot; <?= $step['label'] ?></div>
                <div class="text-base font-medium text-gray-900"><?= $step['title'] ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        
        <!-- Right: Revenue Streams & Impact -->
        <div class="space-y-12">
          <div class="bg-gray-100 rounded-2xl p-12 text-gray-900 relative overflow-hidden group border border-gray-200">
            <div class="absolute top-0 right-0 p-12 opacity-10 group-hover:rotate-12 transition-transform duration-700">
                <i data-lucide="gem" class="w-32 h-32 text-amber-400"></i>
            </div>
            <h4 class="text-2xl font-light mb-10 text-gray-900">Diversified Revenue Architecture</h4>
            <div class="grid grid-cols-1 gap-4 relative z-10">
                <?php
                $streams = [
                    'Equity stakes in portfolio ventures',
                    'Profit-sharing from impact projects',
                    'Strategic consulting & advisory fees',
                    'Platform & IP licensing',
                    'Tiered membership subscriptions'
                ];
                foreach ($streams as $s):
                ?>
                <div class="flex items-center gap-4 p-4 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 transition-colors">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
                    <span class="text-sm font-light text-gray-600"><?= $s ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-200 flex items-center gap-4">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <div class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-bold" style="font-family: 'Sora', sans-serif;">Resilient Economic Model</div>
            </div>
          </div>

          <!-- Impact Metrics Mini-Dashboard -->
          <div class="grid grid-cols-2 gap-6">
            <div class="p-8 bg-emerald-50 rounded-2xl border border-emerald-100 text-center group hover:bg-white transition-all duration-500">
                <div class="text-3xl font-brand font-light text-emerald-900 mb-2">12.5%</div>
                <div class="text-[10px] text-emerald-600 uppercase tracking-widest font-bold">Avg. Growth Rate</div>
            </div>
            <div class="p-8 bg-indigo-50 rounded-2xl border border-indigo-100 text-center group hover:bg-white transition-all duration-500">
                <div class="text-3xl font-brand font-light text-indigo-900 mb-2">500+</div>
                <div class="text-[10px] text-indigo-600 uppercase tracking-widest font-bold">Experts Engaged</div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <!-- Strategic Positioning - Cinematic Finale -->
  <section class="border-t border-gray-900 bg-gray-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="https://images.unsplash.com/photo-1444723121867-7a241cacace9?w=1600&fit=crop" alt="City at night" class="w-full h-full object-cover opacity-40">
      <div class="absolute inset-0 bg-gradient-to-r from-gray-900/95 via-gray-900/80 to-gray-900/60"></div>
    </div>
    <!-- Abstract Glow -->
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-indigo-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-emerald-500/5 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-32 md:py-48 relative">
      <div class="max-w-4xl">
        <div class="flex items-center gap-4 mb-10 text-white/40">
          <div class="text-[10px] font-bold uppercase tracking-[0.4em]">Strategic Horizon</div>
        </div>
        
        <h2 class="font-brand text-4xl md:text-6xl font-light leading-[1.1] mb-12">
          The PearlX is not about quick money. It is about building systems that <span class="text-indigo-400">create, multiply, and protect wealth</span> across generations.
        </h2>
        
        <div class="grid md:grid-cols-3 gap-4 pt-16 border-t border-white/10">
            <div class="p-6 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 hover:border-indigo-400/30 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 flex items-center justify-center group-hover:bg-indigo-500/20 transition-colors">
                  <i data-lucide="eye" class="w-4 h-4 text-indigo-400"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-white/20">01</span>
              </div>
              <div class="text-[10px] text-white/40 uppercase tracking-widest mb-2 group-hover:text-indigo-400 transition-colors">Vision</div>
              <p class="text-sm font-light text-white/60 leading-relaxed">A long-term perspective that transcends market cycles, focusing on enduring value.</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 hover:border-emerald-400/30 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 flex items-center justify-center group-hover:bg-emerald-500/20 transition-colors">
                  <i data-lucide="leaf" class="w-4 h-4 text-emerald-400"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-white/20">02</span>
              </div>
              <div class="text-[10px] text-white/40 uppercase tracking-widest mb-2 group-hover:text-emerald-400 transition-colors">Sustainability</div>
              <p class="text-sm font-light text-white/60 leading-relaxed">Ethical growth models that harmonize financial returns with profound social impact.</p>
            </div>
            <div class="p-6 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 hover:border-amber-400/30 hover:-translate-y-0.5 transition-all duration-200 group">
              <div class="flex items-center justify-between mb-4">
                <div class="w-9 h-9 rounded-xl bg-amber-500/10 flex items-center justify-center group-hover:bg-amber-500/20 transition-colors">
                  <i data-lucide="landmark" class="w-4 h-4 text-amber-400"></i>
                </div>
                <span class="text-[9px] uppercase tracking-widest text-white/20">03</span>
              </div>
              <div class="text-[10px] text-white/40 uppercase tracking-widest mb-2 group-hover:text-amber-400 transition-colors">Legacy</div>
              <p class="text-sm font-light text-white/60 leading-relaxed">Developing the infrastructure for generational knowledge and capital transfer.</p>
            </div>
        </div>
        
        <div class="mt-12 flex flex-col sm:flex-row sm:items-center justify-between gap-6 pt-8 border-t border-white/10">
            <p class="text-sm font-light text-white/50 max-w-sm">Ready to find your place in the network?</p>
            <a href="<?= site_url('member') ?>" class="inline-flex items-center gap-4 px-10 py-5 bg-white text-gray-900 text-sm font-bold rounded-lg hover:bg-gray-100 hover:shadow-xl transition-all duration-200 shadow-2xl shrink-0">
                Begin Your Journey <i data-lucide="chevron-right" class="w-5 h-5 text-gray-300"></i>
            </a>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const hero = document.getElementById('hero');
      
      // Hero-specific tracking for the polishing brush
      if (hero) {
        hero.addEventListener('mousemove', e => {
          const rect = hero.getBoundingClientRect();
          const pxX = e.clientX - rect.left;
          const pxY = e.clientY - rect.top;
          
          hero.style.setProperty('--mouse-px-x', `${pxX}px`);
          hero.style.setProperty('--mouse-px-y', `${pxY}px`);
          
          // Local percentage for the hero's tighter grid reveal
          const lx = (pxX / rect.width) * 100;
          const ly = (pxY / rect.height) * 100;
          hero.style.setProperty('--mouse-x', `${lx}%`);
          hero.style.setProperty('--mouse-y', `${ly}%`);
        });
      }
    });
  </script>

<?php render_footer(); ?>
