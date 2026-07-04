<?php
require_once __DIR__ . '/includes/bootstrap.php';

$error   = get_flash('error');
$success = get_flash('success');

$member_count = (int) db()->query("SELECT COUNT(*) FROM members")->fetchColumn();

render_header(
    'Join the Network — The PearlX',
    'Request membership and join the trusted value-creation ecosystem.',
    'antialiased'
);
?>

<style>
  body { min-height: 100vh; }
  .tier-card { cursor: pointer; }
</style>

<div class="fixed inset-0 -z-10">
  <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600&fit=crop" alt="" class="w-full h-full object-cover">
  <div class="absolute inset-0 bg-white/90"></div>
</div>

<section class="max-w-6xl mx-auto px-6 py-16">

  <?php if ($error): ?>
    <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm rounded-xl flex items-center gap-3" role="alert">
      <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i> <?= e($error) ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm rounded-xl flex items-center gap-3" role="alert">
      <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500 shrink-0"></i> <?= e($success) ?>
    </div>
  <?php endif; ?>

  <div class="grid lg:grid-cols-[1fr_1.4fr] gap-12 items-start">

    <!-- LEFT: Header + Tier Cards -->
    <div>
      <div class="mb-8">
        <div class="w-10 h-10 rounded-full bg-[#0F1F3D] flex items-center justify-center mb-4">
          <i data-lucide="user-plus" class="w-5 h-5 text-white"></i>
        </div>
        <h1 class="font-brand text-3xl font-light text-gray-900 mb-2">Join the Network</h1>
        <p class="text-gray-400 font-light text-sm leading-relaxed">Apply for membership and gain access to The PearlX ecosystem.</p>
        <?php if ($member_count > 0): ?>
          <p class="text-xs text-gray-400 mt-3 flex items-center gap-1.5">
            <i data-lucide="users" class="w-3.5 h-3.5 text-blue-400"></i>
            Join <?= $member_count ?>+ members building the future of value creation.
          </p>
        <?php endif; ?>
      </div>

      <!-- Step indicator — desktop only -->
      <div class="hidden lg:flex items-center gap-3 mb-6">
        <div class="flex items-center gap-2">
          <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-[10px] flex items-center justify-center font-medium">1</span>
          <span class="text-xs text-gray-900 font-medium">Choose a tier</span>
        </div>
        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-gray-300"></i>
        <div class="flex items-center gap-2">
          <span id="step2-dot" class="w-6 h-6 rounded-full bg-gray-100 text-gray-400 text-[10px] flex items-center justify-center font-medium transition-colors">2</span>
          <span id="step2-label" class="text-xs text-gray-400 transition-colors">Fill in your details</span>
        </div>
      </div>

      <!-- Tier cards -->
      <div class="space-y-3" role="radiogroup" aria-label="Membership tier">

        <?php
        $tiers = [
          'Explorer' => [
            'price'    => 'Free',
            'italic'   => true,
            'badge'    => null,
            'benefits' => ['Ecosystem Newsletter', 'Public Event Invites', 'Community Directory'],
            'note'     => null,
            'bg'       => 'bg-stone-50',
            'border'   => 'border-stone-200',
            'accent'   => 'text-white',
            'pricebg'  => 'text-stone-700',
            'checkclr' => 'text-emerald-500',
          ],
          'Builder' => [
            'price'    => '$499/yr',
            'italic'   => false,
            'badge'    => 'Preferred',
            'benefits' => ['All Explorer Benefits', 'Priority Deal Flow', 'Personal Dashboard'],
            'note'     => null,
            'bg'       => 'bg-gray-900',
            'border'   => 'border-gray-800',
            'accent'   => 'text-gray-400',
            'pricebg'  => 'text-white',
            'checkclr' => 'text-emerald-400',
          ],
          'Partner' => [
            'price'    => 'Custom',
            'italic'   => true,
            'badge'    => null,
            'benefits' => ['All Builder Benefits', 'Governance Seats', 'Direct GP Access'],
            'note'     => '<a href="mailto:partners@pearlexchange.com" class="underline underline-offset-2 hover:text-amber-600 transition" onclick="event.stopPropagation()">Contact us</a> for pricing',
            'bg'       => 'bg-amber-50',
            'border'   => 'border-amber-100',
            'accent'   => 'text-amber-600',
            'pricebg'  => 'text-amber-700',
            'checkclr' => 'text-amber-500',
          ],
        ];
        foreach ($tiers as $key => $t):
          $isBuilder = $key === 'Builder';
        ?>
        <button type="button"
          role="radio" aria-checked="<?= $isBuilder ? 'true' : 'false' ?>"
          id="tier-<?= $key ?>"
          data-tier="<?= $key ?>"
          data-price="<?= e($t['price']) ?>"
          onclick="selectTier(this)"
          class="tier-card w-full text-left rounded-xl p-5 border-2 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-gray-900
            <?= $t['bg'] ?> <?= $t['border'] ?> <?= $isBuilder ? 'shadow-lg shadow-gray-900/15' : 'shadow-sm' ?>">

          <?php if ($t['badge']): ?>
            <span data-badge class="inline-block mb-3 text-[10px] uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-white/10 text-gray-300">
              <?= e($t['badge']) ?>
            </span>
          <?php endif; ?>

          <div class="mb-3">
            <span class="text-[10px] uppercase tracking-widest <?= $t['accent'] ?>"><?= $key ?></span>
            <div data-light class="text-xl font-light mt-0.5 <?= $t['pricebg'] ?> <?= $t['italic'] ? 'italic' : '' ?>"><?= e($t['price']) ?></div>
          </div>

          <ul class="space-y-2">
            <?php foreach ($t['benefits'] as $b): ?>
              <li data-item class="flex items-center gap-2 text-xs font-light <?= $isBuilder ? 'text-gray-300' : 'text-gray-600' ?>">
                <i data-check data-lucide="check" class="w-3 h-3 <?= $t['checkclr'] ?> shrink-0"></i>
                <?= e($b) ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php if ($t['note']): ?>
            <p class="mt-3 text-[10px] <?= $t['accent'] ?>"><?= $t['note'] ?></p>
          <?php endif; ?>
        </button>
        <?php endforeach; ?>
      </div>

      <!-- Trust strip -->
      <div class="mt-6 flex items-center justify-center gap-5 text-[10px] text-gray-400">
        <span class="flex items-center gap-1"><i data-lucide="lock" class="w-3 h-3 text-gray-300"></i> Secure</span>
        <span class="w-px h-3 bg-gray-200"></span>
        <span class="flex items-center gap-1"><i data-lucide="eye-off" class="w-3 h-3 text-gray-300"></i> Private</span>
        <span class="w-px h-3 bg-gray-200"></span>
        <span class="flex items-center gap-1"><i data-lucide="mail-x" class="w-3 h-3 text-gray-300"></i> No spam</span>
      </div>
    </div>

    <!-- RIGHT: Application Form -->
    <div id="application-form" class="bg-white/80 backdrop-blur-sm rounded-xl border border-stone-200 shadow-xl shadow-stone-100/50 border-t-2 border-t-gray-900 p-8">

      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-light text-gray-900">Application Form</h3>
        <span id="tier-badge" class="text-[10px] uppercase tracking-widest px-3 py-1 rounded-full border transition-all
          bg-gray-900 text-white border-gray-900">
          Builder · $499/yr
        </span>
      </div>

      <form action="<?= site_url('register-action') ?>" method="POST" class="space-y-4" novalidate>
        <?= csrf_field() ?>

        <fieldset class="space-y-4">
          <legend class="sr-only">Personal Information</legend>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label for="full_name" class="text-xs tracking-wide text-gray-400 ml-1">Full Name <span class="text-rose-400">*</span></label>
              <input type="text" id="full_name" name="full_name" required autocomplete="name" placeholder="John Doe"
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
            </div>
            <div class="space-y-1">
              <label for="email" class="text-xs tracking-wide text-gray-400 ml-1">Email Address <span class="text-rose-400">*</span></label>
              <input type="email" id="email" name="email" required autocomplete="email" placeholder="john@example.com"
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
              <p id="email-error" class="hidden text-[10px] text-rose-500 ml-1">Enter a valid email address.</p>
            </div>
          </div>
        </fieldset>

        <fieldset class="space-y-4">
          <legend class="sr-only">Contact & Role</legend>
          <div class="border-t border-gray-100 pt-4">
            <p class="text-[10px] uppercase tracking-widest text-gray-300 mb-3 ml-1">Contact & Role</p>
          </div>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label for="phone" class="text-xs tracking-wide text-gray-400 ml-1">Phone <span class="text-gray-300">(optional)</span></label>
              <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+1 555 000 0000"
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
            </div>
            <div class="space-y-1">
              <label for="member_class" class="text-xs tracking-wide text-gray-400 ml-1">Member Class <span class="text-rose-400">*</span></label>
              <div class="relative">
                <select id="member_class" name="member_class" required
                  class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition appearance-none pr-10">
                  <option value="" disabled selected>Select your role</option>
                  <option value="Entrepreneur">Entrepreneur</option>
                  <option value="Investor">Investor</option>
                  <option value="Professional">Professional</option>
                  <option value="Researcher">Researcher</option>
                  <option value="Student/Fellow">Student/Fellow</option>
                </select>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset class="space-y-4">
          <legend class="sr-only">Password</legend>
          <div class="border-t border-gray-100 pt-4">
            <p class="text-[10px] uppercase tracking-widest text-gray-300 mb-3 ml-1">Security</p>
          </div>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label for="password" class="text-xs tracking-wide text-gray-400 ml-1">Password <span class="text-rose-400">*</span></label>
              <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" minlength="8"
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
              <div class="flex gap-1 mt-1.5 px-1" aria-hidden="true">
                <div id="str-1" class="h-1.5 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                <div id="str-2" class="h-1.5 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                <div id="str-3" class="h-1.5 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
              </div>
              <p id="str-label" class="text-[10px] text-gray-400 ml-1 h-3"></p>
            </div>
            <div class="space-y-1">
              <label for="password_confirm" class="text-xs tracking-wide text-gray-400 ml-1">Confirm Password <span class="text-rose-400">*</span></label>
              <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password" placeholder="••••••••"
                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
              <p id="pw-mismatch" class="hidden text-[10px] text-rose-500 ml-1 mt-1">Passwords do not match.</p>
            </div>
          </div>
        </fieldset>

        <input type="hidden" id="membership_tier" name="membership_tier" value="Builder">

        <div class="pt-2 space-y-3">
          <button type="submit" id="submit-btn"
            class="w-full py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 transition-all flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed shadow-lg shadow-gray-900/20">
            Submit Application <i data-lucide="arrow-right" class="w-4 h-4 text-white/60"></i>
          </button>
          <p class="text-[11px] text-gray-400 text-center flex items-center justify-center gap-1">
            <i data-lucide="clock" class="w-3 h-3 text-gray-300"></i> Your application will be reviewed within 48 hours.
          </p>
        </div>
      </form>

      <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs text-gray-400 italic">
          By applying, you agree to our <a href="<?= site_url('governance') ?>" class="underline underline-offset-2 hover:text-gray-700 transition">ethical compliance framework</a>.
        </p>
        <p class="text-xs text-gray-500 shrink-0">Already a member? <a href="<?= site_url('login') ?>" class="text-gray-900 font-medium border-b border-gray-300 ml-1">Sign in</a></p>
      </div>
    </div>

  </div>
</section>

<script>
(function () {

  const tierBadgeStyles = {
    Explorer: 'bg-stone-100 text-stone-600 border-stone-200',
    Builder:  'bg-gray-900 text-white border-gray-900',
    Partner:  'bg-amber-100 text-amber-700 border-amber-200',
  };

  const tierCardStyles = {
    Explorer: { bg: 'bg-stone-50',  border: 'border-stone-200', shadow: 'shadow-sm' },
    Builder:  { bg: 'bg-gray-900',  border: 'border-gray-800',  shadow: 'shadow-lg shadow-gray-900/15' },
    Partner:  { bg: 'bg-amber-50',  border: 'border-amber-100', shadow: 'shadow-sm' },
  };

  function selectTier(btn) {
    const tier  = btn.dataset.tier;
    const price = btn.dataset.price;

    document.querySelectorAll('.tier-card').forEach(function (card) {
      var active   = card === btn;
      var cardTier = card.dataset.tier;
      var styles   = tierCardStyles[cardTier];

      card.setAttribute('aria-checked', active ? 'true' : 'false');

      // Remove all possible bg/border/shadow combos then re-apply correct ones
      ['bg-stone-50','bg-gray-900','bg-amber-50',
       'border-stone-200','border-gray-800','border-amber-100',
       'shadow-sm','shadow-lg','shadow-gray-900/15',
       'ring-2','ring-offset-2','ring-gray-400'].forEach(function(c){ card.classList.remove(c); });

      card.classList.add(styles.bg, styles.border);
      styles.shadow.split(' ').forEach(function(c){ card.classList.add(c); });

      if (active) {
        card.classList.add('ring-2','ring-offset-2','ring-gray-400');
      }
    });

    document.getElementById('membership_tier').value = tier;

    var formBadge = document.getElementById('tier-badge');
    formBadge.textContent = tier + ' · ' + price;
    formBadge.className = 'text-[10px] uppercase tracking-widest px-3 py-1 rounded-full border transition-all ' + tierBadgeStyles[tier];

    var dot   = document.getElementById('step2-dot');
    var label = document.getElementById('step2-label');
    dot.classList.remove('bg-gray-100', 'text-gray-400');
    dot.classList.add('bg-gray-900', 'text-white');
    label.classList.remove('text-gray-400');
    label.classList.add('text-gray-900');
  }

  window.selectTier = selectTier;

  // --- Email blur validation ---
  var emailInput = document.getElementById('email');
  var emailError = document.getElementById('email-error');

  emailInput.addEventListener('blur', function () {
    var invalid = emailInput.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value);
    emailError.classList.toggle('hidden', !invalid);
    emailInput.classList.toggle('border-rose-300', !!invalid);
  });
  emailInput.addEventListener('input', function () {
    emailError.classList.add('hidden');
    emailInput.classList.remove('border-rose-300');
  });

  // --- Password strength + confirm validation ---
  var pw        = document.getElementById('password');
  var pwc       = document.getElementById('password_confirm');
  var mismatch  = document.getElementById('pw-mismatch');
  var submitBtn = document.getElementById('submit-btn');
  var bars      = [1, 2, 3].map(function (i) { return document.getElementById('str-' + i); });
  var strLabel  = document.getElementById('str-label');
  var barColors = ['bg-rose-400', 'bg-amber-400', 'bg-emerald-400'];
  var strNames  = ['Weak', 'Fair', 'Strong'];

  function strength(v) {
    var s = 0;
    if (v.length >= 8) s++;
    if (/[A-Z]/.test(v) && /[0-9]/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    return s;
  }

  function validatePasswords() {
    var bad = pwc.value.length > 0 && pw.value !== pwc.value;
    mismatch.classList.toggle('hidden', !bad);
    pwc.classList.toggle('border-rose-300', bad);
    submitBtn.disabled = bad;
  }

  pw.addEventListener('input', function () {
    var s = pw.value ? strength(pw.value) : 0;
    bars.forEach(function (bar, i) {
      bar.className = 'h-1.5 flex-1 rounded-full transition-colors duration-300 ' +
        (s > 0 && i < s ? barColors[s - 1] : 'bg-gray-100');
    });
    strLabel.textContent = s > 0 ? strNames[s - 1] : '';
    validatePasswords();
  });

  pwc.addEventListener('input', validatePasswords);

  // Init
  selectTier(document.getElementById('tier-Builder'));

})();
</script>

<?php render_footer(); ?>
