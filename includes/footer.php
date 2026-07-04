  </main>
  <footer class="border-t border-[#162847] bg-[#0F1F3D] py-12 md:py-20">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
      <div class="grid md:grid-cols-4 gap-12 mb-16">
        
        <!-- Brand -->
        <div class="md:col-span-2">
          <a href="<?= site_url() ?>" class="flex items-center gap-2 mb-6">
            <div class="w-8 h-8 rounded-full bg-[#2563EB] flex items-center justify-center">
              <i data-lucide="shell" class="w-4 h-4 text-white"></i>
            </div>
            <span class="font-brand text-lg font-light text-white">The PearlX</span>
          </a>
          <p class="text-sm font-light text-white/50 leading-relaxed max-w-sm mb-8">
            A hybrid corporate–impact network connecting knowledge, capital, innovation, and people into a trusted value-creation ecosystem.
          </p>
          <div class="flex items-center gap-4">
            <a href="#" class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:border-white/30 transition-all"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
            <a href="#" class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:border-white/30 transition-all"><i data-lucide="twitter" class="w-4 h-4"></i></a>
          </div>
        </div>

        <!-- Ecosystem Map -->
        <div>
          <h4 class="text-xs font-light uppercase tracking-widest text-white/30 mb-6">Ecosystem</h4>
          <ul class="space-y-3">
            <li><a href="<?= site_url('capital') ?>" class="text-sm font-light text-white/50 hover:text-white transition">PearlX Capital</a></li>
            <li><a href="<?= site_url('knowledge') ?>" class="text-sm font-light text-white/50 hover:text-white transition">PearlX Knowledge</a></li>
            <li><a href="<?= site_url('enterprise') ?>" class="text-sm font-light text-white/50 hover:text-white transition">PearlX Enterprise</a></li>
            <li><a href="<?= site_url('digital') ?>" class="text-sm font-light text-white/50 hover:text-white transition">PearlX Digital</a></li>
            <li><a href="<?= site_url('impact') ?>" class="text-sm font-light text-white/50 hover:text-white transition">PearlX Impact</a></li>
          </ul>
        </div>

        <!-- Resources -->
        <div>
          <h4 class="text-xs font-light uppercase tracking-widest text-white/30 mb-6">Platform</h4>
          <ul class="space-y-3">
            <li><a href="<?= site_url('governance') ?>" class="text-sm font-light text-white/50 hover:text-white transition">Governance</a></li>
            <li><a href="<?= site_url('member') ?>" class="text-sm font-light text-white/50 hover:text-white transition">Membership</a></li>
            <li><a href="<?= site_url('login') ?>" class="text-sm font-light text-white/50 hover:text-white transition">Sign In</a></li>
            <li><a href="#" class="text-sm font-light text-white/50 hover:text-white transition">Terms of Access</a></li>
          </ul>
        </div>

      </div>

      <!-- Legal Bottom -->
      <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="text-xs text-white/30 font-light">
          &copy; <?= date('Y') ?> The PearlX. All rights reserved.
        </div>
        <div class="flex items-center gap-6">
          <span class="flex items-center gap-2 text-[10px] text-white/30 uppercase tracking-widest">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i> Audited Compliance
          </span>
          <span class="flex items-center gap-2 text-[10px] text-white/30 uppercase tracking-widest">
            <i data-lucide="globe" class="w-3.5 h-3.5 text-blue-400"></i> Global Network
          </span>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Mobile menu toggle
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
      menuToggle.addEventListener('click', () => {
        const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', !expanded);
        mobileMenu.classList.toggle('hidden');
      });
    }

    // Global Mouse Tracking for Luster Trail
    window.addEventListener('mousemove', e => {
      const x = (e.clientX / window.innerWidth) * 100;
      const y = (e.clientY / window.innerHeight) * 100;
      document.body.style.setProperty('--mouse-x', `${x}%`);
      document.body.style.setProperty('--mouse-y', `${y}%`);
    });

    // Smooth scroll for anchor links (modern feel)
    document.documentElement.style.scrollBehavior = 'smooth';
  </script>
</body>
</html>

</div>
