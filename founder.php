<?php
require_once __DIR__ . '/includes/bootstrap.php';
render_header('Our Founder — Dr. Ngabo Timothy Omusigiri', 'Meet the visionary founder of The PearlX, Dr. Ngabo Timothy Omusigiri.');
?>

<main>

  <!-- Hero -->
  <section class="relative overflow-hidden bg-white pt-20 pb-16">
    <div class="absolute inset-0 -z-10">
      <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1600&fit=crop" alt="" class="w-full h-full object-cover opacity-10" aria-hidden="true">
    </div>
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="flex flex-col md:flex-row items-center gap-16">

        <!-- Photo -->
        <div class="flex-shrink-0">
          <div class="relative w-64 h-64 md:w-80 md:h-80">
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-gray-100 to-gray-50 border border-gray-100 shadow-xl"></div>
            <img src="<?= site_url('asset/timothy.jpeg') ?>" alt="Dr. Ngabo Timothy Omusigiri"
                 class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-lg">
          </div>
        </div>

        <!-- Intro -->
        <div class="flex-1 text-center md:text-left">
          <p class="text-xs font-light uppercase tracking-widest text-gray-400 mb-3">Founder · Est. 2026</p>
          <h1 class="font-brand text-4xl md:text-5xl font-light text-gray-900 leading-tight mb-2">Dr. Ngabo Timothy</h1>
          <h2 class="font-brand text-2xl md:text-3xl font-light text-gray-400 mb-6">Omusigiri</h2>
          <p class="text-base font-light text-gray-600 leading-relaxed max-w-xl">
            Also known as <span class="text-gray-900">Ngabo</span>, he is a visionary youth leader and the Founder of The PearlX. Inspired by a dream born in 2026, he traveled to India with a mission far beyond academics — to build global connections among young generations and promote unity, leadership, business innovation, and human development across the world.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Quote -->
  <section class="bg-gray-50 border-y border-gray-100 py-16">
    <div class="max-w-3xl mx-auto px-6 lg:px-8 text-center">
      <i data-lucide="quote" class="w-8 h-8 text-gray-200 mx-auto mb-6"></i>
      <blockquote class="font-brand text-xl md:text-2xl font-light text-gray-700 leading-relaxed italic mb-6">
        "I did not travel to the world to seek success for myself alone, but to build bridges that connect generations, inspire humanity, and create a future where every young mind has purpose."
      </blockquote>
      <cite class="text-sm font-light text-gray-400 not-italic">— Dr. Omusigiri Timothy</cite>
    </div>
  </section>

  <!-- Story & Vision -->
  <section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-16">

        <div>
          <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
              <i data-lucide="shell" class="w-4 h-4 text-indigo-500"></i>
            </div>
            <h3 class="font-brand text-xl font-light text-gray-900">The Journey</h3>
          </div>
          <p class="text-sm font-light text-gray-600 leading-relaxed">
          Dr. Omusigiri Timothy's journey to India was not only driven by academics, but by a greater purpose — building international relationships, inspiring unity, and addressing the broader concerns of humanity for both present and future generations. His dream, born in 2026, grew into The PearlX: a platform designed to connect young people across nations, cultures, and backgrounds.
          </p>
        </div>

        <div>
          <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
              <i data-lucide="globe" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <h3 class="font-brand text-xl font-light text-gray-900">The Vision</h3>
          </div>
          <p class="text-sm font-light text-gray-600 leading-relaxed">
            Through The PearlX, he aims to bring together people from different nations to promote interrelations, collaboration, leadership, innovation, and empowerment among the youth. His vision focuses on creating opportunities that encourage global understanding, shared growth, and a future where young people work together to positively transform society.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Pillars -->
  <section class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <p class="text-xs font-light uppercase tracking-widest text-gray-400 text-center mb-10">What He Stands For</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php
        $pillars = [
          ['icon' => 'users',       'label' => 'Global Unity',      'desc' => 'Connecting nations through shared purpose',     'color' => 'text-indigo-500',  'bg' => 'bg-indigo-50',  'hover' => 'hover:border-indigo-100'],
          ['icon' => 'lightbulb',   'label' => 'Innovation',        'desc' => 'Turning ideas into enduring impact',            'color' => 'text-amber-500',   'bg' => 'bg-amber-50',   'hover' => 'hover:border-amber-100'],
          ['icon' => 'trending-up', 'label' => 'Youth Leadership',  'desc' => 'Empowering the next generation to lead',       'color' => 'text-emerald-500', 'bg' => 'bg-emerald-50', 'hover' => 'hover:border-emerald-100'],
          ['icon' => 'heart',       'label' => 'Human Development', 'desc' => 'Building systems that uplift every individual', 'color' => 'text-rose-500',    'bg' => 'bg-rose-50',    'hover' => 'hover:border-rose-100'],
        ];
        foreach ($pillars as $p): ?>
          <div class="bg-white border border-gray-100 rounded-xl p-6 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group <?= $p['hover'] ?>">
            <div class="flex items-center justify-between mb-4">
              <div class="w-9 h-9 rounded-xl <?= $p['bg'] ?> flex items-center justify-center group-hover:opacity-80 transition-opacity">
                <i data-lucide="<?= $p['icon'] ?>" class="w-4 h-4 <?= $p['color'] ?>"></i>
              </div>
            </div>
            <div class="text-base font-brand font-light text-gray-900 mb-1"><?= $p['label'] ?></div>
            <p class="text-xs font-light text-gray-400 leading-relaxed"><?= $p['desc'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-xl mx-auto px-6 text-center">
      <h3 class="font-brand text-2xl font-light text-gray-900 mb-4">Join the Network He Built</h3>
      <p class="text-sm font-light text-gray-500 mb-8">Become part of the global community Dr. Ngabo envisioned — where every young mind has purpose.</p>
      <a href="<?= site_url('member') ?>" class="group inline-flex items-center gap-3 px-8 py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
          <i data-lucide="user-plus" class="w-3.5 h-3.5 text-white"></i>
        </div>
        Become a Member
      </a>
    </div>
  </section>

</main>

<?php render_footer(); ?>
