<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Fetch skills from database for the categories section
$skills = db()->query("SELECT * FROM skills ORDER BY name ASC")->fetchAll();

render_header(
    'skillswap — Learn & Teach Peer-to-Peer',
    'Trade your skills for new ones — no money needed. Connect with experts worldwide for 1-on-1 micro-learning sessions.',
    'bg-[#FAFAF8] antialiased'
);
?>

  <!-- Custom Skillswap Styles -->
  <link href="https://fonts.googleapis.com/css2?family=Handlee&display=swap" rel="stylesheet">
  <style>
    :root {
      --brand: #FF6B35;
      --brand-dark: #E8521A;
      --brand-soft: rgba(255, 107, 53, 0.08);
      --ink: #0F0F0F;
      --muted: #7A7A92;
      --surface-warm: #FAFAF8;
      --border: #E8E8F0;
    }

    /* ── HERO SECTION ── */
    .hero-skillswap {
      padding: 80px 0 120px;
      position: relative;
      overflow: visible;
      background: var(--surface-warm);
    }

    .hero-mesh {
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      background: 
        radial-gradient(circle at 80% 20%, rgba(255, 107, 53, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 20% 80%, rgba(124, 58, 237, 0.1) 0%, transparent 50%);
    }

    .hero-grid-skillswap {
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      background-image: linear-gradient(rgba(15, 15, 15, 0.05) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(15, 15, 15, 0.05) 1px, transparent 1px);
      background-size: 40px 40px;
      mask-image: radial-gradient(ellipse 80% 50% at 50% 50%, black 0%, transparent 100%);
      -webkit-mask-image: radial-gradient(ellipse 80% 50% at 50% 50%, black 0%, transparent 100%);
    }

    .hero-skillswap .container { position: relative; z-index: 10; }

    .hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--brand-soft);
      border: 1px solid rgba(255, 107, 53, 0.2);
      color: var(--brand-dark);
      font-weight: 700;
      font-size: 0.8rem;
      padding: 0.4rem 1rem;
      border-radius: 50px;
      margin-bottom: 1.5rem;
    }

    .hero-skillswap h1 {
      font-family: 'Sora', sans-serif;
      font-weight: 800;
      font-size: clamp(2.5rem, 5vw, 4.2rem);
      letter-spacing: -0.05em;
      line-height: 0.88;
      margin-bottom: 1.5rem;
    }

    .hero-skillswap h1 em { font-style: normal; color: var(--brand); }
    .hero-skillswap h1 .underline-word { position: relative; white-space: nowrap; }
    .hero-skillswap h1 .underline-word svg {
      position: absolute; bottom: -8px; left: 0; width: 100%; overflow: visible;
    }

    .hero-sub {
      font-size: 1.15rem;
      color: var(--muted);
      max-width: 480px;
      margin-bottom: 2.5rem;
      line-height: 1.6;
    }

    /* ── FLOATING CARDS ── */
    .float-card {
      position: absolute;
      background: #ffffff;
      border: 1.5px solid #ffffff;
      border-radius: 18px;
      padding: 12px 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.12), 0 5px 15px rgba(0,0,0,0.04);
      display: flex;
      align-items: center;
      gap: 12px;
      z-index: 20;
      animation: float-anim 4s ease-in-out infinite;
      white-space: nowrap;
      pointer-events: none;
    }

    .fc-1 { top: 15%; left: -10%; animation-delay: 0s; }
    .fc-2 { bottom: 20%; right: -5%; animation-delay: 1.5s; }
    
    .fc-icon {
      width: 36px; height: 36px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; flex-shrink: 0;
    }

    @keyframes float-anim {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-25px) rotate(2deg); }
    }

    /* ── CARDS ── */
    .card-skillswap {
      background: white;
      border: 1px solid var(--border);
      border-radius: 20px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      height: 100%;
    }

    .card-skillswap:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.05);
      border-color: var(--brand);
    }

    .step-icon {
      width: 50px; height: 50px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem; margin-bottom: 1.5rem;
      background: var(--brand-soft); color: var(--brand);
    }

    .pill-category {
      background: white; border: 1px solid var(--border);
      padding: 0.6rem 1.5rem; border-radius: 50px;
      text-decoration: none; color: var(--ink); font-weight: 600;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: inline-flex; align-items: center; gap: 8px;
    }

    .pill-category:hover {
      border-color: var(--brand); background: var(--brand-soft);
      color: var(--brand-dark); transform: scale(1.05);
    }

    .btn-brand-skillswap {
      background: var(--brand); color: white; font-weight: 700;
      padding: 0.8rem 2rem; border-radius: 12px; border: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: inline-block;
      text-decoration: none;
    }

    .btn-brand-skillswap:hover {
      background: var(--brand-dark); color: white;
      transform: translateY(-2px); box-shadow: 0 10px 20px rgba(255, 107, 53, 0.2);
    }

    .section-padding { padding: 100px 0; }
  </style>

  <!-- Hero Section -->
  <section class="hero-skillswap">
    <div class="hero-mesh"></div>
    <div class="hero-grid-skillswap"></div>
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div>
          <div class="hero-tag">
            <span class="w-2 h-2 bg-[#FF6B35] rounded-full animate-ping"></span>
            Join 12,000+ active swappers
          </div>
          <h1>Learn anything. <br>
            <em class="underline-word">
              teach
              <svg viewBox="0 0 120 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6C24 2 60 2 116 4" stroke="#FF6B35" stroke-width="3" stroke-linecap="round"/></svg>
            </em>
            what you know.
          </h1>
          <p class="hero-sub font-light">Trade your skills for new ones — no money needed. Connect with experts worldwide for 1-on-1 micro-learning sessions.</p>
          <div class="flex flex-wrap gap-3 mt-8">
            <a href="<?= site_url('member') ?>" class="btn-brand-skillswap">Start Your First Swap</a>
            <a href="#how" class="inline-flex items-center gap-2 px-8 py-3 bg-white border-2 border-gray-900 text-gray-900 font-bold rounded-xl hover:bg-gray-50 transition-all">
              <i data-lucide="play-circle" class="w-5 h-5 text-sky-500"></i> How it works
            </a>
          </div>
          
          <div class="mt-12 flex items-center gap-4">
            <div class="flex -space-x-3">
              <img src="https://i.pravatar.cc/150?u=1" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
              <img src="https://i.pravatar.cc/150?u=2" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
              <img src="https://i.pravatar.cc/150?u=3" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
            </div>
            <div class="text-sm font-medium text-gray-400">
              <span class="text-gray-900 font-bold">4.9/5 stars</span> from 3k+ reviews
            </div>
          </div>
        </div>
        
        <div class="relative hidden lg:block">
          <div class="position-relative">
            <!-- Floating Cards -->
            <div class="float-card fc-1">
              <div class="fc-icon bg-emerald-50 text-emerald-600 shadow-sm"><i data-lucide="check-circle-2" class="w-5 h-5"></i></div>
              <div>
                <div class="font-bold text-sm leading-none">Swap Confirmed!</div>
                <div class="text-[10px] text-gray-400 mt-1">Python ⇄ Guitar</div>
              </div>
            </div>
            
            <div class="float-card fc-2">
              <div class="fc-icon bg-indigo-50 text-indigo-600 shadow-sm"><i data-lucide="video" class="w-5 h-5"></i></div>
              <div>
                <div class="font-bold text-sm leading-none">Live Session</div>
                <div class="text-[10px] text-gray-400 mt-1">Starting in 5m</div>
              </div>
            </div>

            <!-- Hero Main Card -->
            <div class="card-skillswap shadow-2xl border-0 mx-auto overflow-hidden" style="max-width: 420px;">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&h=600&fit=crop" class="w-full h-64 object-cover" alt="Collaboration">
              <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                  <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase tracking-wider rounded-full border border-emerald-100">Teaches: UI Design</span>
                  <i data-lucide="repeat" class="w-4 h-4 text-gray-300"></i>
                  <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase tracking-wider rounded-full border border-indigo-100">Learns: Python</span>
                </div>
                <div class="flex items-center gap-4">
                  <img src="https://i.pravatar.cc/150?u=aisha" class="w-12 h-12 rounded-full border border-gray-100">
                  <div>
                    <h6 class="font-bold text-gray-900 m-0">Aisha Kamara</h6>
                    <p class="text-[10px] text-gray-400 m-0">Lagos, Nigeria • 47 swaps</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How it Works -->
  <section id="how" class="section-padding bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="text-center mb-16 reveal">
        <h2 class="font-brand text-4xl font-bold text-gray-900 mb-4">Simple steps to <span class="text-[#FF6B35]">master</span> a skill</h2>
        <p class="text-gray-500 mx-auto max-w-2xl font-light">We've removed the friction from learning. No payments, no schedules, just pure knowledge exchange.</p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="card-skillswap p-8 reveal">
          <div class="step-icon">01</div>
          <h4 class="text-xl font-bold mb-3">Profile</h4>
          <p class="text-gray-500 text-sm font-light">List your expertise and what you want to learn. Our AI handles the matching.</p>
        </div>
        <div class="card-skillswap p-8 reveal">
          <div class="step-icon" style="background: rgba(34, 197, 94, 0.1); color: #22C55E;">02</div>
          <h4 class="text-xl font-bold mb-3">Match</h4>
          <p class="text-gray-500 text-sm font-light">Connect with users whose skills perfectly complement your own learning goals.</p>
        </div>
        <div class="card-skillswap p-8 reveal">
          <div class="step-icon" style="background: rgba(124, 58, 237, 0.1); color: #7C3AED;">03</div>
          <h4 class="text-xl font-bold mb-3">Session</h4>
          <p class="text-gray-500 text-sm font-light">Hop on a 30-minute video call within the platform. Teach first, then learn.</p>
        </div>
        <div class="card-skillswap p-8 reveal">
          <div class="step-icon" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">04</div>
          <h4 class="text-xl font-bold mb-3">Level Up</h4>
          <p class="text-gray-500 text-sm font-light">Earn reputation points and badges to unlock advanced community features.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories -->
  <section id="skills" class="section-padding">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="text-center mb-16 reveal">
        <h2 class="font-brand text-4xl font-bold text-gray-900 mb-4">Browse over <span class="text-[#FF6B35]">100+</span> skill categories</h2>
      </div>
      <div class="flex flex-wrap justify-center gap-3 mt-8 reveal">
        <?php foreach ($skills as $skill): ?>
        <a href="#" class="pill-category">
            <i data-lucide="<?= e($skill['icon']) ?>" class="w-4 h-4 text-gray-400"></i> <?= e($skill['name']) ?>
        </a>
        <?php endforeach; ?>
        <a href="#" class="pill-category font-bold border-gray-900 bg-gray-900 text-white hover:bg-gray-800">View all skills <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
    </div>
  </section>

  <!-- Community Section -->
  <section id="community" class="section-padding bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div class="reveal">
          <h2 class="font-brand text-4xl font-bold text-gray-900 mb-6">Learning that feels like <span class="text-[#FF6B35]">winning</span>.</h2>
          <p class="text-gray-500 text-lg font-light mb-10 leading-relaxed">We've gamified the experience to keep you motivated. Track your streaks, earn exclusive badges, and climb the leaderboard as you share your expertise.</p>
          
          <div class="space-y-8">
            <div class="flex gap-4">
              <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-500"></i>
              </div>
              <div>
                <h6 class="font-bold text-gray-900 mb-1">Consistency Streaks</h6>
                <p class="text-sm text-gray-400 font-light">Daily rewards for staying active and helping others learn.</p>
              </div>
            </div>
            <div class="flex gap-4">
              <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-500"></i>
              </div>
              <div>
                <h6 class="font-bold text-gray-900 mb-1">Verified Badges</h6>
                <p class="text-sm text-gray-400 font-light">Showcase your teaching expertise with platform-verified credentials.</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="reveal">
          <div class="card-skillswap p-12 bg-gray-50 border-0 shadow-xl">
            <h5 class="font-bold text-gray-900 mb-8">Featured Expertise</h5>
            <div class="space-y-4">
              <?php
              $experts = db()->query("
                SELECT m.full_name, s.name as skill_name, s.icon 
                FROM member_skills ms 
                JOIN members m ON ms.member_id = m.id 
                JOIN skills s ON ms.skill_id = s.id 
                WHERE ms.type = 'teach' 
                ORDER BY ms.created_at DESC 
                LIMIT 3
              ")->fetchAll();
              
              if (empty($experts)): ?>
                <p class="text-sm text-gray-400 italic">Be the first to share your expertise!</p>
              <?php else: 
                $ranks = ['text-amber-400', 'text-gray-300', 'text-amber-700'];
                foreach ($experts as $i => $expert): ?>
              <div class="flex items-center justify-between p-4 bg-white rounded-xl border shadow-sm hover:border-[#FF6B35]/30 transition-all">
                <div class="flex items-center gap-4">
                  <span class="font-bold <?= $ranks[$i] ?? 'text-gray-200' ?> text-2xl"><?= $i + 1 ?></span>
                  <div class="w-10 h-10 rounded-full bg-gray-900 text-white flex items-center justify-center font-brand text-xs">
                    <?= substr($expert['full_name'], 0, 1) ?>
                  </div>
                  <div>
                    <span class="font-bold text-gray-900 block"><?= e($expert['full_name']) ?></span>
                    <span class="text-[10px] text-gray-400">Teaches <?= e($expert['skill_name']) ?></span>
                  </div>
                </div>
                <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center">
                    <i data-lucide="<?= e($expert['icon']) ?>" class="w-4 h-4 text-orange-600"></i>
                </div>
              </div>
              <?php endforeach; endif; ?>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-100">
                <a href="<?= site_url('member') ?>" class="text-xs font-bold text-[#FF6B35] flex items-center gap-2 hover:gap-3 transition-all">
                    Become a featured expert <i data-lucide="arrow-right" class="w-4 h-4 text-gray-400"></i>
                </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="section-padding">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="card-skillswap bg-gray-900 text-white p-16 text-center relative overflow-hidden">
        <div class="relative z-10 py-4">
          <h2 class="font-brand text-5xl font-bold mb-6">Ready to start your <span class="text-[#FF6B35]">swap</span>?</h2>
          <p class="text-xl text-white/50 max-w-2xl mx-auto mb-12 font-light">Join thousands of students and professionals learning for free. No credit card required, ever.</p>
          <div class="flex flex-wrap justify-center gap-4">
            <a href="<?= site_url('member') ?>" class="btn-brand-skillswap text-lg">Create Free Profile</a>
            <a href="#skills" class="inline-flex items-center gap-2 px-10 py-4 bg-transparent border-2 border-white/20 text-white font-bold rounded-xl hover:border-white transition-all">Browse Skills</a>
          </div>
        </div>
        <div class="absolute inset-0 opacity-20" style="background: radial-gradient(circle at 80% 20%, #FF6B35 0%, transparent 50%);"></div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Scroll Reveal
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) entry.target.classList.add('active');
        });
      }, { threshold: 0.1 });
      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
  </script>

<?php render_footer(); ?>
