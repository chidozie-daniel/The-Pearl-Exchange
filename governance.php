<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/trustees.php';

// --------------------------------------------------------------------------
// Data
// --------------------------------------------------------------------------
$db = db();

// Top-line ecosystem stats
$statMembers      = (int)   $db->query("SELECT COUNT(*) FROM members")->fetchColumn();
$statOpenProps    = (int)   $db->query("SELECT COUNT(*) FROM proposals WHERE status = 'open'")->fetchColumn();
$statVotes        = (int)   $db->query("SELECT COUNT(*) FROM votes")->fetchColumn();
$statCredits      = (float) $db->query("SELECT COALESCE(SUM(weight), 0) FROM votes")->fetchColumn();
$statUniqueVoters = (int)   $db->query("SELECT COUNT(DISTINCT member_id) FROM votes")->fetchColumn();

// Active proposals (single-query aggregate; no N+1)
$activeProposals = $db->query("
    SELECT p.*,
           COALESCE(SUM(v.weight), 0)     AS total_weight,
           COUNT(DISTINCT v.member_id)    AS voter_count
    FROM proposals p
    LEFT JOIN votes v ON v.proposal_id = p.id
    WHERE p.status = 'open'
    GROUP BY p.id
    ORDER BY p.created_at DESC
")->fetchAll();

// Archive tab (passed / rejected / implemented)
$archiveStatus = $_GET['archive'] ?? 'passed';
if (!in_array($archiveStatus, ['passed', 'rejected', 'implemented'], true)) {
    $archiveStatus = 'passed';
}
$archiveStmt = $db->prepare("
    SELECT p.*,
           COALESCE(SUM(v.weight), 0)     AS total_weight,
           COUNT(DISTINCT v.member_id)    AS voter_count
    FROM proposals p
    LEFT JOIN votes v ON v.proposal_id = p.id
    WHERE p.status = ?
    GROUP BY p.id
    ORDER BY p.created_at DESC
    LIMIT 6
");
$archiveStmt->execute([$archiveStatus]);
$archiveProposals = $archiveStmt->fetchAll();

// Per-proposal credit goal: derive from min_credits_to_vote (floor 1000)
$proposalGoal = function (array $p): int {
    $base = (float) ($p['min_credits_to_vote'] ?? 20);
    return max(1000, (int) round($base * 50));
};

// Styling tables
$categoryColors = [
    'grant'          => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-100', 'dot' => 'bg-emerald-500'],
    'policy'         => ['bg' => 'bg-indigo-50',  'text' => 'text-indigo-700',  'border' => 'border-indigo-100',  'dot' => 'bg-indigo-500'],
    'infrastructure' => ['bg' => 'bg-sky-50',     'text' => 'text-sky-700',     'border' => 'border-sky-100',     'dot' => 'bg-sky-500'],
    'community'      => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'border' => 'border-amber-100',   'dot' => 'bg-amber-500'],
];
$fallbackCat = ['bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-100', 'dot' => 'bg-gray-500'];

$statusMeta = [
    'passed'      => ['label' => 'Passed',      'icon' => 'check-circle', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500'],
    'rejected'    => ['label' => 'Rejected',    'icon' => 'x-circle',     'bg' => 'bg-rose-50',    'text' => 'text-rose-700',    'dot' => 'bg-rose-500'],
    'implemented' => ['label' => 'Implemented', 'icon' => 'rocket',       'bg' => 'bg-violet-50',  'text' => 'text-violet-700',  'dot' => 'bg-violet-500'],
];

// Trustee data
$committees   = trustee_committees();
$disclosures  = governance_disclosures();

// Category pills available on active proposals
$availableCategories = [];
foreach ($activeProposals as $p) {
    $c = $p['category'] ?? 'community';
    $availableCategories[$c] = true;
}
$availableCategories = array_keys($availableCategories);

render_header(
    'Governance & Trust — The PearlX',
    'Transparency, accountability, and member-led decision-making across The PearlX ecosystem.',
    'bg-white antialiased pearlx-glow'
);
?>

  <!-- HERO -->
  <section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10">
      <img src="https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=1600&fit=crop" alt="Governance" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-r from-white/85 via-white/65 to-white/20"></div>
    </div>
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-16 md:py-20 lg:py-24">
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- Left: Text -->
      <div>
        <div class="flex items-center gap-2 mb-4 text-gray-400">
          <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500"></i>
          <span class="text-xs font-light tracking-wider uppercase">Trust Architecture</span>
        </div>
        <h1 class="font-brand text-4xl md:text-5xl font-light tracking-[-0.02em] text-gray-900 leading-[1.2] mb-6">
          Governed by principles.<br>
          <span class="text-gray-600">Led by members.</span>
        </h1>
        <p class="text-lg font-light text-gray-700 leading-relaxed mb-8">
          The PearlX operates under a rigorous governance framework designed to protect assets, ensure ethical compliance, and give every verified member a meaningful voice.
        </p>

        <div class="flex flex-wrap items-center gap-2 text-xs mb-6">
          <a href="#proposals" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:border-gray-300 rounded-lg shadow-sm transition flex items-center gap-1.5">
            <i data-lucide="vote" class="w-3 h-3 text-indigo-500"></i> Active Proposals
          </a>
          <a href="#trustees" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:border-gray-300 rounded-lg shadow-sm transition flex items-center gap-1.5">
            <i data-lucide="users" class="w-3 h-3 text-amber-500"></i> Trustees
          </a>
          <a href="#how" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:border-gray-300 rounded-lg shadow-sm transition flex items-center gap-1.5">
            <i data-lucide="workflow" class="w-3 h-3 text-sky-500"></i> How It Works
          </a>
          <a href="#archive" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:border-gray-300 rounded-lg shadow-sm transition flex items-center gap-1.5">
            <i data-lucide="archive" class="w-3 h-3 text-emerald-500"></i> Archive
          </a>
        </div>

        <a href="#proposals"
          class="inline-flex items-center gap-2 px-6 py-3 bg-gray-900 text-white text-sm font-light rounded-lg hover:bg-gray-800 transition shadow-lg shadow-gray-900/20">
          <i data-lucide="vote" class="w-4 h-4 text-white/60"></i> Cast Your Vote
        </a>
      </div>

      <!-- Right: Live stats panel -->
      <div>
        <div class="flex items-center gap-2 mb-6">
          <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
          <span class="text-[10px] uppercase tracking-widest text-gray-400">Live Network Data</span>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div class="p-5 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-100 hover:-translate-y-0.5 transition-all duration-200 group">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center mb-3 group-hover:bg-indigo-100 transition-colors">
              <i data-lucide="users" class="w-4 h-4 text-indigo-500"></i>
            </div>
            <div class="text-3xl font-brand font-light text-gray-900" data-counter="<?= $statMembers ?>"><?= $statMembers ?></div>
            <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Verified Members</div>
          </div>
          <div class="p-5 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 hover:-translate-y-0.5 transition-all duration-200 group">
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center mb-3 group-hover:bg-amber-100 transition-colors">
              <i data-lucide="vote" class="w-4 h-4 text-amber-500"></i>
            </div>
            <div class="text-3xl font-brand font-light text-gray-900" data-counter="<?= $statOpenProps ?>"><?= $statOpenProps ?></div>
            <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Open Proposals</div>
          </div>
          <div class="p-5 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 hover:-translate-y-0.5 transition-all duration-200 group">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center mb-3 group-hover:bg-emerald-100 transition-colors">
              <i data-lucide="check-square" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <div class="text-3xl font-brand font-light text-gray-900" data-counter="<?= $statVotes ?>"><?= $statVotes ?></div>
            <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Votes Cast</div>
          </div>
          <div class="p-5 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-violet-100 hover:-translate-y-0.5 transition-all duration-200 group">
            <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center mb-3 group-hover:bg-violet-100 transition-colors">
              <i data-lucide="coins" class="w-4 h-4 text-violet-500"></i>
            </div>
            <div class="text-3xl font-brand font-light text-gray-900">
              <span class="text-sm text-gray-400 align-top mr-0.5">P</span><?= number_format((int)$statCredits) ?>
            </div>
            <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Credits Staked</div>
          </div>
        </div>

        <div class="mt-6 pt-6 border-t border-gray-100 flex items-center justify-between">
          <span class="text-[10px] text-gray-400 uppercase tracking-widest"><?= $statUniqueVoters ?> unique voters</span>
          <span class="flex items-center gap-1.5 text-[10px] text-emerald-600 uppercase tracking-widest">
            <i data-lucide="shield-check" class="w-3 h-3"></i> Audited
          </span>
        </div>
      </div>

    </div>
    </div>
  </section>

  <!-- ====================================================================
       LIVE STATS STRIP
       ==================================================================== -->
  <section class="border-t border-gray-100 bg-white/60 backdrop-blur-sm">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-12">
      <div class="flex items-center gap-4 mb-8">
        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
        <span class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-medium">Live Ecosystem Data</span>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
              <i data-lucide="users" class="w-4 h-4 text-indigo-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Total</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900" data-counter="<?= $statMembers ?>"><?= $statMembers ?></div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Verified Members</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition-colors">
              <i data-lucide="vote" class="w-4 h-4 text-amber-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Now</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900" data-counter="<?= $statOpenProps ?>"><?= $statOpenProps ?></div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Open Proposals</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
              <i data-lucide="check-square" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Cast</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900" data-counter="<?= $statVotes ?>"><?= $statVotes ?></div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Votes &middot; <?= number_format($statUniqueVoters) ?> Voters</div>
        </div>
        <div class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-violet-100 hover:-translate-y-0.5 transition-all duration-200 group">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center group-hover:bg-violet-100 transition-colors">
              <i data-lucide="coins" class="w-4 h-4 text-violet-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Deployed</span>
          </div>
          <div class="text-3xl md:text-4xl font-brand font-light text-gray-900">
            <span class="text-base text-gray-400 align-top mr-0.5">P</span><span data-counter="<?= (int) $statCredits ?>"><?= number_format((int) $statCredits) ?></span>
          </div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400 mt-1">Credits Staked</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       HOW GOVERNANCE WORKS
       ==================================================================== -->
  <section id="how" class="border-t border-gray-100 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 md:py-24">
      <div class="max-w-2xl mb-16">
        <h2 class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4 flex items-center gap-2">
          <span class="w-8 h-px bg-gray-200"></span> How It Works
        </h2>
        <h3 class="font-brand text-3xl md:text-4xl font-light text-gray-900 leading-tight">
          Four steps from contribution to <span class="text-gray-400">collective decision.</span>
        </h3>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 relative">
        <?php
        $steps = [
            ['n' => '01', 'title' => 'Earn Credits',      'desc' => 'Complete skill swaps, list expertise, and contribute knowledge to accrue Pearl credits in your ecosystem wallet.', 'icon' => 'coins',       'tint' => 'emerald'],
            ['n' => '02', 'title' => 'Review Proposals',  'desc' => 'Browse active governance initiatives across Grant, Policy, Infrastructure, and Community tracks.',                  'icon' => 'scan-search', 'tint' => 'indigo'],
            ['n' => '03', 'title' => 'Stake Your Weight', 'desc' => 'Allocate credits toward proposals you support. Larger stakes carry stronger voice; credits are locked on vote.',     'icon' => 'check-square','tint' => 'amber'],
            ['n' => '04', 'title' => 'Implement Outcome', 'desc' => 'Trustees ratify passed proposals and the Ethics Board publishes an audit trail of every decision.',                  'icon' => 'rocket',      'tint' => 'violet'],
        ];
        foreach ($steps as $i => $s): ?>
          <div class="relative p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-<?= $s['tint'] ?>-100 hover:-translate-y-0.5 transition-all duration-200 group">
            <?php if ($i < count($steps) - 1): ?>
              <div class="hidden lg:block absolute top-14 right-[-0.75rem] w-6 h-px bg-gray-200 z-10"></div>
            <?php endif; ?>
            <div class="flex items-center justify-between mb-6">
              <div class="w-10 h-10 rounded-xl bg-<?= $s['tint'] ?>-50 flex items-center justify-center group-hover:bg-<?= $s['tint'] ?>-100 transition-colors">
                <i data-lucide="<?= $s['icon'] ?>" class="w-5 h-5 text-<?= $s['tint'] ?>-500"></i>
              </div>
              <span class="text-3xl font-brand font-light text-gray-200 group-hover:text-<?= $s['tint'] ?>-200 transition-colors"><?= $s['n'] ?></span>
            </div>
            <h4 class="text-lg font-medium text-gray-900 mb-2"><?= e($s['title']) ?></h4>
            <p class="text-sm text-gray-500 font-light leading-relaxed"><?= e($s['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 p-6 bg-gray-900 text-white rounded-xl">
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
            <i data-lucide="info" class="w-4 h-4 text-white"></i>
          </div>
          <p class="text-sm font-light text-white/80 leading-relaxed">
            Every vote is recorded on an immutable ledger. Credits staked on passed proposals return at 1.2&times;; credits on rejected proposals return at face value.
          </p>
        </div>
        <a href="<?= site_url(is_logged_in() ? 'dashboard?tab=governance' : 'member') ?>" class="shrink-0 px-6 py-3 bg-white text-gray-900 text-xs font-bold rounded-lg hover:bg-gray-100 transition flex items-center gap-2">
          <?= is_logged_in() ? 'Go to Dashboard' : 'Join to Participate' ?> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       TRUST ARCHITECTURE — Trustees + Compliance
       ==================================================================== -->
  <section id="trustees" class="border-t border-gray-100 bg-gray-50/30">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 md:py-24">

      <div class="grid md:grid-cols-3 gap-8 mb-12">
        <div class="md:col-span-2">
          <h2 class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4 flex items-center gap-2">
            <span class="w-8 h-px bg-gray-200"></span> Board of Trustees
          </h2>
          <h3 class="font-brand text-3xl md:text-4xl font-light text-gray-900 leading-tight">
            Independent experts. <br><span class="text-gray-400">Verifiable credentials.</span>
          </h3>
        </div>
        <div class="flex flex-col justify-end">
          <div class="grid grid-cols-2 gap-3">
            <?php foreach ($disclosures as $d): ?>
              <div class="p-3 bg-white border border-gray-100 rounded-xl">
                <div class="text-[9px] uppercase tracking-widest text-gray-400 mb-1"><?= e($d['label']) ?></div>
                <div class="text-xs font-medium text-gray-900"><?= e($d['value']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Committees -->
      <div class="space-y-6 mb-12">
        <?php foreach ($committees as $c):
          $tint = $c['accent'] ?? 'gray';
        ?>
          <div class="bg-white border border-gray-100 rounded-xl p-8 md:p-10 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center gap-6 mb-8 pb-8 border-b border-gray-100">
              <div class="w-12 h-12 rounded-xl bg-<?= $tint ?>-50 border border-<?= $tint ?>-100 flex items-center justify-center shrink-0">
                <i data-lucide="<?= e($c['icon']) ?>" class="w-5 h-5 text-<?= $tint ?>-600"></i>
              </div>
              <div class="flex-grow">
                <h4 class="text-xl font-medium text-gray-900 mb-1"><?= e($c['name']) ?></h4>
                <p class="text-sm font-light text-gray-500 leading-relaxed"><?= e($c['summary']) ?></p>
              </div>
              <div class="text-[10px] uppercase tracking-widest text-<?= $tint ?>-600 font-bold bg-<?= $tint ?>-50 border border-<?= $tint ?>-100 px-3 py-1 rounded-lg shrink-0">
                <?= count($c['members']) ?> Member<?= count($c['members']) === 1 ? '' : 's' ?>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <?php foreach ($c['members'] as $m): ?>
                <div class="p-5 bg-gray-50 rounded-xl border border-gray-100 hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                  <div class="flex items-center justify-between mb-4">
                    <img src="<?= e($m['avatar']) ?>" alt="<?= e($m['name']) ?>" class="w-10 h-10 rounded-xl bg-<?= $tint ?>-50 border border-<?= $tint ?>-100 object-cover" loading="lazy">
                    <span class="text-[9px] uppercase tracking-widest text-<?= $tint ?>-400"><?= e($m['role']) ?></span>
                  </div>
                  <div class="text-sm font-medium text-gray-900 mb-1"><?= e($m['name']) ?></div>
                  <p class="text-xs font-light text-gray-500 leading-relaxed"><?= e($m['bio']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Compliance Dark Card (preserved, restyled) -->
      <div class="bg-gray-900 text-white p-10 md:p-12 rounded-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-10 opacity-10 group-hover:rotate-12 transition-transform">
          <i data-lucide="scale" class="w-40 h-40 text-amber-500"></i>
        </div>
        <div class="relative z-10 max-w-3xl">
          <h3 class="text-2xl md:text-3xl font-brand font-light mb-8">Compliance &amp; Reporting</h3>
          <div class="grid md:grid-cols-3 gap-8">
            <div>
              <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mb-4">
                <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
              </div>
              <h4 class="text-sm font-medium mb-2">Audited Financials</h4>
              <p class="text-xs text-white/50 font-light leading-relaxed">Annual third-party audits of all ecosystem funds and operational accounts.</p>
            </div>
            <div>
              <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mb-4">
                <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
              </div>
              <h4 class="text-sm font-medium mb-2">Impact Verification</h4>
              <p class="text-xs text-white/50 font-light leading-relaxed">Independent measurement of community wealth and social outcomes.</p>
            </div>
            <div>
              <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mb-4">
                <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
              </div>
              <h4 class="text-sm font-medium mb-2">KYC/AML Standards</h4>
              <p class="text-xs text-white/50 font-light leading-relaxed">Rigorous background verification for all partners and institutional members.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       ACTIVE PROPOSALS
       ==================================================================== -->
  <section id="proposals" class="border-t border-gray-100 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 md:py-24">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div class="max-w-2xl">
          <h2 class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4 flex items-center gap-2">
            <span class="w-8 h-px bg-gray-200"></span> Active Proposals
          </h2>
          <h3 class="font-brand text-3xl md:text-4xl font-light text-gray-900 leading-tight">
            Shape the future of the ecosystem.
          </h3>
          <p class="text-base font-light text-gray-500 leading-relaxed mt-4">
            Each proposal passes once it reaches its credit threshold before the deadline. Your stake is locked only when you cast.
          </p>
        </div>
        <?php if (is_logged_in()): ?>
          <a href="<?= site_url('dashboard?tab=governance') ?>" class="group shrink-0 inline-flex items-center gap-3 px-6 py-3 bg-gray-900 text-white text-xs font-medium rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
              <i data-lucide="arrow-up-right" class="w-3 h-3 text-white"></i>
            </div>
            Open Voting Dashboard
          </a>
        <?php else: ?>
          <a href="<?= site_url('member') ?>" class="group shrink-0 inline-flex items-center gap-3 px-6 py-3 bg-gray-900 text-white text-xs font-medium rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
              <i data-lucide="arrow-up-right" class="w-3 h-3 text-white"></i>
            </div>
            Join to Vote
          </a>
        <?php endif; ?>
      </div>

      <!-- Category Filter -->
      <?php if (count($activeProposals) > 1 && count($availableCategories) > 1): ?>
        <div class="flex flex-wrap items-center gap-2 mb-8" data-proposal-filter>
          <span class="text-[10px] uppercase tracking-widest text-gray-400 mr-2">Filter</span>
          <button type="button" data-filter="all" class="px-3 py-1.5 text-xs font-medium rounded-full border border-gray-900 bg-gray-900 text-white transition">
            All <span class="opacity-50 ml-1"><?= count($activeProposals) ?></span>
          </button>
          <?php foreach ($availableCategories as $cat):
            $cCount = 0;
            foreach ($activeProposals as $pp) if (($pp['category'] ?? '') === $cat) $cCount++;
            $meta = $categoryColors[$cat] ?? $fallbackCat;
          ?>
            <button type="button" data-filter="<?= e($cat) ?>" class="px-3 py-1.5 text-xs font-medium rounded-full border border-gray-200 text-gray-600 bg-white hover:border-gray-900 hover:text-gray-900 transition flex items-center gap-1.5">
              <span class="w-1.5 h-1.5 rounded-full <?= $meta['dot'] ?>"></span>
              <?= e(ucfirst($cat)) ?> <span class="opacity-50"><?= $cCount ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Proposal Grid -->
      <?php if (empty($activeProposals)): ?>
        <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-xl p-12 text-center">
          <div class="w-14 h-14 mx-auto rounded-full bg-white border border-gray-100 flex items-center justify-center mb-6">
            <i data-lucide="inbox" class="w-6 h-6 text-gray-400"></i>
          </div>
          <h4 class="text-lg font-medium text-gray-900 mb-2">No active proposals right now</h4>
          <p class="text-sm font-light text-gray-500 max-w-md mx-auto mb-6">The next voting cycle opens soon. In the meantime, explore how past decisions shaped the network.</p>
          <a href="#archive" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white text-xs font-medium rounded-full hover:bg-gray-800 transition">
            View Archive <i data-lucide="arrow-down" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      <?php else: ?>
        <div class="grid md:grid-cols-2 gap-6" data-proposal-grid>
          <?php foreach ($activeProposals as $p):
            $cat      = $p['category'] ?? 'community';
            $catMeta  = $categoryColors[$cat] ?? $fallbackCat;
            $goal     = $proposalGoal($p);
            $progress = $goal > 0 ? min(100, ($p['total_weight'] / $goal) * 100) : 0;
            $endsAt   = !empty($p['ends_at']) ? strtotime($p['ends_at']) : null;
            $secondsLeft = $endsAt ? ($endsAt - time()) : null;
            $isClosed = $secondsLeft !== null && $secondsLeft <= 0;

            if ($secondsLeft === null)        $timeLabel = 'No deadline';
            elseif ($secondsLeft <= 0)        $timeLabel = 'Voting closed';
            elseif ($secondsLeft < 3600)      $timeLabel = 'Closes in ' . max(1, (int) round($secondsLeft / 60)) . 'm';
            elseif ($secondsLeft < 86400)     $timeLabel = 'Closes in ' . max(1, (int) round($secondsLeft / 3600)) . 'h';
            else                              $timeLabel = 'Ends ' . date('d M', $endsAt) . ' &middot; ' . (int) ceil($secondsLeft / 86400) . 'd left';
          ?>
            <article data-proposal-card data-category="<?= e($cat) ?>" class="group flex flex-col p-8 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
              <!-- Category + Deadline -->
              <div class="flex items-center justify-between mb-5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 <?= $catMeta['bg'] ?> <?= $catMeta['text'] ?> text-[10px] font-bold uppercase rounded-full border <?= $catMeta['border'] ?>">
                  <span class="w-1.5 h-1.5 rounded-full <?= $catMeta['dot'] ?>"></span>
                  <?= e(ucfirst($cat)) ?>
                </span>
                <span class="text-[10px] uppercase tracking-widest text-gray-400 flex items-center gap-1.5" <?= $endsAt ? 'data-countdown="' . (int) $endsAt . '"' : '' ?>>
                  <i data-lucide="clock" class="w-3 h-3 <?= $isClosed ? 'text-rose-400' : 'text-gray-300' ?>"></i>
                  <?= $timeLabel ?>
                </span>
              </div>

              <!-- Title + Description -->
              <h3 class="text-lg md:text-xl font-medium text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors"><?= e($p['title']) ?></h3>
              <p class="text-sm font-light text-gray-500 leading-relaxed mb-8 line-clamp-3"><?= e($p['description']) ?></p>

              <!-- Progress -->
              <div class="mt-auto">
                <div class="flex items-end justify-between mb-2">
                  <div>
                    <div class="text-[10px] uppercase tracking-widest text-gray-400">Staked</div>
                    <div class="text-lg font-brand font-light text-gray-900">
                      P <?= number_format((float) $p['total_weight'], 0) ?>
                      <span class="text-xs text-gray-400">/ P <?= number_format($goal, 0) ?></span>
                    </div>
                  </div>
                  <div class="text-right">
                    <div class="text-[10px] uppercase tracking-widest text-gray-400">Voters</div>
                    <div class="text-lg font-brand font-light text-gray-900"><?= (int) $p['voter_count'] ?></div>
                  </div>
                </div>
                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden mb-5">
                  <div class="h-full <?= $progress >= 100 ? 'bg-emerald-500' : ($isClosed ? 'bg-gray-300' : 'bg-gray-900') ?> rounded-full transition-all duration-700" style="width: <?= number_format($progress, 2) ?>%"></div>
                </div>

                <!-- Context-aware CTA -->
                <?php if ($isClosed): ?>
                  <button type="button" disabled class="w-full py-2.5 bg-gray-100 text-gray-400 text-xs font-medium rounded-full cursor-not-allowed flex items-center justify-center gap-2">
                    <i data-lucide="lock" class="w-3.5 h-3.5"></i> Voting Closed
                  </button>
                <?php elseif (is_logged_in()): ?>
                  <a href="<?= site_url('dashboard?tab=governance') ?>" class="w-full py-2.5 bg-gray-900 text-white text-xs font-medium rounded-full hover:bg-indigo-600 transition flex items-center justify-center gap-2">
                    View &amp; Vote <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                  </a>
                <?php else: ?>
                  <a href="<?= site_url('login') ?>" class="w-full py-2.5 border border-gray-200 text-gray-900 text-xs font-medium rounded-full hover:border-gray-900 hover:bg-gray-50 transition flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-3.5 h-3.5 text-gray-400"></i> Sign in to Vote
                  </a>
                <?php endif; ?>

                <!-- Meta -->
                <div class="flex items-center gap-4 mt-4 pt-4 border-t border-gray-50 text-[10px] text-gray-400">
                  <span class="flex items-center gap-1.5">
                    <i data-lucide="coins" class="w-3 h-3"></i>
                    Min stake P <?= number_format((float) ($p['min_credits_to_vote'] ?? 0), 0) ?>
                  </span>
                  <span class="flex items-center gap-1.5">
                    <i data-lucide="calendar" class="w-3 h-3"></i>
                    Posted <?= date('d M Y', strtotime($p['created_at'])) ?>
                  </span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ====================================================================
       ARCHIVE
       ==================================================================== -->
  <section id="archive" class="border-t border-gray-100 bg-gray-50/40">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 md:py-24">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div class="max-w-2xl">
          <h2 class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4 flex items-center gap-2">
            <span class="w-8 h-px bg-gray-200"></span> Archive
          </h2>
          <h3 class="font-brand text-3xl md:text-4xl font-light text-gray-900 leading-tight">
            Every decision on the record.
          </h3>
          <p class="text-base font-light text-gray-500 leading-relaxed mt-4">
            A permanent ledger of resolved governance activity. Click any status to review historic outcomes.
          </p>
        </div>
      </div>

      <!-- Status Tabs -->
      <div class="flex flex-wrap items-center gap-2 mb-8 border-b border-gray-100 pb-1">
        <?php foreach (['passed', 'implemented', 'rejected'] as $tab):
          $active = $archiveStatus === $tab;
          $m = $statusMeta[$tab];
        ?>
          <a href="<?= site_url('governance') ?>?archive=<?= $tab ?>#archive" class="flex items-center gap-2 px-4 py-3 text-sm font-light transition relative <?= $active ? 'text-gray-900' : 'text-gray-400 hover:text-gray-700' ?>">
            <i data-lucide="<?= $m['icon'] ?>" class="w-4 h-4 <?= $active ? $m['text'] : 'text-gray-300' ?>"></i>
            <?= $m['label'] ?>
            <?php if ($active): ?>
              <span class="absolute bottom-[-4px] left-0 right-0 h-0.5 bg-gray-900"></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($archiveProposals)): ?>
        <div class="bg-white border border-dashed border-gray-200 rounded-xl p-12 text-center">
          <p class="text-sm text-gray-400 italic">No <?= e($archiveStatus) ?> proposals in the archive yet.</p>
        </div>
      <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($archiveProposals as $p):
            $cat      = $p['category'] ?? 'community';
            $catMeta  = $categoryColors[$cat] ?? $fallbackCat;
            $m        = $statusMeta[$archiveStatus];
            $goal     = $proposalGoal($p);
            $progress = $goal > 0 ? min(100, ($p['total_weight'] / $goal) * 100) : 0;
          ?>
            <article class="p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-300">
              <div class="flex items-center justify-between mb-4">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 <?= $catMeta['bg'] ?> <?= $catMeta['text'] ?> text-[10px] font-bold uppercase rounded-full border <?= $catMeta['border'] ?>">
                  <span class="w-1.5 h-1.5 rounded-full <?= $catMeta['dot'] ?>"></span>
                  <?= e(ucfirst($cat)) ?>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 <?= $m['bg'] ?> <?= $m['text'] ?> text-[10px] font-bold uppercase rounded-full">
                  <i data-lucide="<?= $m['icon'] ?>" class="w-3 h-3"></i>
                  <?= $m['label'] ?>
                </span>
              </div>
              <h4 class="text-base font-medium text-gray-900 mb-2 line-clamp-2"><?= e($p['title']) ?></h4>
              <p class="text-xs font-light text-gray-500 leading-relaxed mb-5 line-clamp-3"><?= e($p['description']) ?></p>
              <div class="w-full h-1 bg-gray-100 rounded-full overflow-hidden mb-3">
                <div class="h-full <?= $m['dot'] ?>" style="width: <?= number_format($progress, 2) ?>%"></div>
              </div>
              <div class="flex items-center justify-between text-[10px] text-gray-400">
                <span>P <?= number_format((float) $p['total_weight'], 0) ?> staked</span>
                <span><?= (int) $p['voter_count'] ?> voters &middot; <?= date('M Y', strtotime($p['created_at'])) ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ====================================================================
       REPORTING REPOSITORY (unchanged per user request)
       ==================================================================== -->
  <section class="border-t border-gray-100 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20">
      <div class="flex items-center justify-between mb-12">
        <div>
          <h2 class="text-2xl font-light text-gray-900 mb-2">Reporting Repository</h2>
          <p class="text-sm text-gray-500 font-light">Access our public disclosures and audited performance reports.</p>
        </div>
        <i data-lucide="file-text" class="w-8 h-8 text-gray-200"></i>
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        <a href="<?= site_url('member') ?>" class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
              <i data-lucide="download-cloud" class="w-4 h-4 text-blue-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Members Only</span>
          </div>
          <div class="text-sm font-medium text-gray-900 mb-1">Annual Report 2026</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400">Audited · PDF</div>
        </a>
        <a href="<?= site_url('member') ?>" class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
              <i data-lucide="download-cloud" class="w-4 h-4 text-indigo-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Members Only</span>
          </div>
          <div class="text-sm font-medium text-gray-900 mb-1">Impact Framework v2.0</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400">Compliance · PDF</div>
        </a>
        <a href="<?= site_url('member') ?>" class="p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
              <i data-lucide="download-cloud" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <span class="text-[9px] uppercase tracking-widest text-gray-300">Members Only</span>
          </div>
          <div class="text-sm font-medium text-gray-900 mb-1">Ethics Charter</div>
          <div class="text-[10px] uppercase tracking-widest text-gray-400">Bylaws · PDF</div>
        </a>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       Progressive Enhancement JS: counters, countdown, category filter
       ==================================================================== -->
  <script>
    (function () {
      // Animated stat counters
      const counters = document.querySelectorAll('[data-counter]');
      const animate = (el) => {
        const target = parseInt(el.getAttribute('data-counter'), 10) || 0;
        const duration = 1200;
        const start = performance.now();
        const format = (n) => n.toLocaleString('en-US');
        const step = (now) => {
          const p = Math.min(1, (now - start) / duration);
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = format(Math.round(target * eased));
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      };
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animate(entry.target);
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.3 });
        counters.forEach((el) => io.observe(el));
      }

      // Live countdown timers
      const fmt = (secs) => {
        if (secs <= 0) return 'Voting closed';
        if (secs < 3600) return 'Closes in ' + Math.max(1, Math.round(secs / 60)) + 'm';
        if (secs < 86400) return 'Closes in ' + Math.max(1, Math.round(secs / 3600)) + 'h';
        return Math.ceil(secs / 86400) + 'd left';
      };
      const tick = () => {
        const now = Math.floor(Date.now() / 1000);
        document.querySelectorAll('[data-countdown]').forEach((el) => {
          const ts = parseInt(el.getAttribute('data-countdown'), 10);
          const diff = ts - now;
          // Preserve the icon, replace the text node
          const icon = el.querySelector('i');
          el.innerHTML = '';
          if (icon) el.appendChild(icon);
          el.appendChild(document.createTextNode(' ' + fmt(diff)));
        });
      };
      if (document.querySelectorAll('[data-countdown]').length) {
        tick();
        setInterval(tick, 60000);
      }

      // Category filter on active proposals
      const filterBar = document.querySelector('[data-proposal-filter]');
      const grid = document.querySelector('[data-proposal-grid]');
      if (filterBar && grid) {
        filterBar.addEventListener('click', (e) => {
          const btn = e.target.closest('button[data-filter]');
          if (!btn) return;
          const filter = btn.getAttribute('data-filter');
          // Toggle active styles
          filterBar.querySelectorAll('button[data-filter]').forEach((b) => {
            b.classList.remove('bg-gray-900', 'text-white', 'border-gray-900');
            b.classList.add('border-gray-200', 'text-gray-600', 'bg-white');
          });
          btn.classList.remove('border-gray-200', 'text-gray-600', 'bg-white');
          btn.classList.add('bg-gray-900', 'text-white', 'border-gray-900');
          // Filter cards
          grid.querySelectorAll('[data-proposal-card]').forEach((card) => {
            const cat = card.getAttribute('data-category');
            card.style.display = (filter === 'all' || filter === cat) ? '' : 'none';
          });
        });
      }

      // Re-run Lucide for any icons injected dynamically
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    })();
  </script>

<?php render_footer(); ?>
