<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
$user = auth();

$tab = $_GET['tab'] ?? 'overview';
$success = get_flash('success');
$error = get_flash('error');

render_header(
    'Member Dashboard — The PearlX',
    'Your personalized member dashboard.',
    'bg-gray-50 antialiased'
);
?>

<div class="max-w-6xl mx-auto px-6 lg:px-8 py-12">

    <?php if ($success): ?>
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-xl flex items-center gap-3">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i> <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-700 text-sm rounded-xl flex items-center gap-3" role="alert">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i> <?= e($error) ?>
        </div>
    <?php endif; ?>
    
    <!-- Header Area -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-400 uppercase tracking-widest mb-3">
                <i data-lucide="shield-check" class="w-3 h-3 text-emerald-500"></i> Verified Member
            </div>
            <h1 class="font-brand text-4xl font-light text-gray-900 mb-2">Welcome, <?= e($user['full_name']) ?></h1>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 bg-gray-900 text-white text-[10px] font-light tracking-wider uppercase rounded-full">
                    <?= e($user['member_class']) ?>
                </span>
                <span class="text-xs text-gray-400 font-light">Ecosystem ID: PX-<?= str_pad($user['id'], 5, '0', STR_PAD_LEFT) ?></span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= site_url('profile') ?>" class="px-5 py-2.5 bg-white border border-gray-200 rounded-full text-sm font-light text-gray-600 hover:border-gray-900 transition flex items-center gap-2">
                <i data-lucide="user-cog" class="w-4 h-4 text-gray-400"></i> Profile Settings
            </a>
            <a href="<?= site_url('logout') ?>" class="p-2.5 bg-white border border-gray-200 rounded-full text-rose-500 hover:bg-rose-50 hover:border-rose-200 transition">
                <i data-lucide="log-out" class="w-4 h-4 text-gray-400"></i>
            </a>
        </div>
    </div>

    <!-- Dashboard Navigation -->
    <div class="flex items-center gap-8 border-b border-gray-200 mb-8 overflow-x-auto no-scrollbar whitespace-nowrap pb-1">
        <a href="?tab=overview" class="pb-4 text-sm font-light transition relative <?= $tab === 'overview' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Overview
            <?php if ($tab === 'overview'): ?>
    <?php
        $memberCount   = db()->query("SELECT COUNT(*) FROM members")->fetchColumn();
        $openDeals     = db()->query("SELECT COUNT(*) FROM deals WHERE status = 'active'")->fetchColumn();
        $mySubmissionsStmt = db()->prepare("SELECT COUNT(*) FROM submissions WHERE member_id = ?");
        $mySubmissionsStmt->execute([$user['id']]);
        $mySubmissions = $mySubmissionsStmt->fetchColumn();
    ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=deals" class="pb-4 text-sm font-light transition relative <?= $tab === 'deals' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Deal Flow
            <?php if ($tab === 'deals'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=knowledge" class="pb-4 text-sm font-light transition relative <?= $tab === 'knowledge' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Knowledge Base
            <?php if ($tab === 'knowledge'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=network" class="pb-4 text-sm font-light transition relative <?= $tab === 'network' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Member Directory
            <?php if ($tab === 'network'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=governance" class="pb-4 text-sm font-light transition relative <?= $tab === 'governance' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Governance
            <?php if ($tab === 'governance'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=impact" class="pb-4 text-sm font-light transition relative <?= $tab === 'impact' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            Impact Report
            <?php if ($tab === 'impact'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
        <a href="?tab=swaps" class="pb-4 text-sm font-light transition relative <?= $tab === 'swaps' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' ?>">
            My Swaps
            <?php 
                $pendingSwapsCount = db()->prepare("SELECT COUNT(*) FROM swap_requests WHERE receiver_id = ? AND status = 'pending'");
                $pendingSwapsCount->execute([$user['id']]);
                $pendingCount = $pendingSwapsCount->fetchColumn();
            ?>
            <?php if ($pendingCount > 0): ?>
                <span class="ml-1 px-1.5 py-0.5 bg-rose-500 text-white text-[8px] font-bold rounded-full"><?= $pendingCount ?></span>
            <?php endif; ?>
            <?php if ($tab === 'swaps'): ?><div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-900"></div><?php endif; ?>
        </a>
    </div>

    <?php if ($tab === 'overview'): ?>
    <?php
        $memberCount   = db()->query("SELECT COUNT(*) FROM members")->fetchColumn();
        $openDeals     = db()->query("SELECT COUNT(*) FROM deals WHERE status = 'active'")->fetchColumn();
        $mySubmissionsStmt = db()->prepare("SELECT COUNT(*) FROM submissions WHERE member_id = ?");
        $mySubmissionsStmt->execute([$user['id']]);
        $mySubmissions = $mySubmissionsStmt->fetchColumn();
        
        $wallet = get_wallet($user['id']);
        generate_recommendations($user['id']);
        $recs = db()->prepare("SELECT * FROM recommendations WHERE member_id = ? AND is_dismissed = FALSE LIMIT 3");
        $recs->execute([$user['id']]);
        $recs = $recs->fetchAll();
    ?>
    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Feed -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Economy & Recommendations -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-900 text-white p-6 rounded-xl shadow-xl shadow-gray-200/50 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:rotate-12 transition-transform">
                        <i data-lucide="wallet" class="w-16 h-16 text-emerald-500"></i>
                    </div>
                    <div class="text-[10px] text-white/40 uppercase tracking-widest mb-1">Ecosystem Balance</div>
                    <div class="text-3xl font-brand font-light">P <?= number_format($wallet['balance'], 2) ?></div>
                    <div class="text-[8px] text-emerald-400 mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-2.5 h-2.5 text-violet-500"></i> +12% this month
                    </div>
                </div>

                <?php foreach ($recs as $rec): ?>
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:border-indigo-100 transition-colors">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-6 h-6 rounded-full bg-indigo-50 flex items-center justify-center">
                            <i data-lucide="<?= $rec['type'] === 'peer' ? 'user-plus' : 'star' ?>" class="w-3 h-3 text-indigo-500"></i>
                        </div>
                        <div class="text-[9px] text-gray-400 uppercase tracking-widest">Recommended</div>
                    </div>
                    <div class="text-xs font-medium text-gray-900 mb-1"><?= e($rec['reason']) ?></div>
                    <a href="?tab=<?= $rec['type'] === 'peer' ? 'network' : 'deals' ?>" class="text-[9px] text-indigo-500 font-bold border-b border-indigo-100">Explore →</a>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="?tab=overview" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-200 hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">My Submissions</div>
                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-gray-300 group-hover:text-indigo-400 transition-colors"></i>
                    </div>
                    <div class="text-2xl font-light text-gray-900 group-hover:text-indigo-600 transition-colors"><?= str_pad($mySubmissions, 2, '0', STR_PAD_LEFT) ?></div>
                </a>
                <a href="?tab=network" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-emerald-200 hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Network Members</div>
                        <i data-lucide="users" class="w-3.5 h-3.5 text-gray-300 group-hover:text-emerald-400 transition-colors"></i>
                    </div>
                    <div class="text-2xl font-light text-gray-900 group-hover:text-emerald-600 transition-colors"><?= $memberCount ?></div>
                </a>
                <a href="?tab=deals" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-200 hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Open Deals</div>
                        <i data-lucide="trending-up" class="w-3.5 h-3.5 text-gray-300 group-hover:text-amber-400 transition-colors"></i>
                    </div>
                    <div class="text-2xl font-light text-gray-900 group-hover:text-amber-600 transition-colors"><?= str_pad($openDeals, 2, '0', STR_PAD_LEFT) ?></div>
                </a>
                <a href="<?= site_url() ?>" class="group bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-sky-200 hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Divisions</div>
                        <i data-lucide="layout-grid" class="w-3.5 h-3.5 text-gray-300 group-hover:text-sky-400 transition-colors"></i>
                    </div>
                    <div class="text-2xl font-light text-gray-900 group-hover:text-sky-600 transition-colors">05</div>
                </a>
            </div>


            <!-- Primary Content -->
            <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="font-brand text-xl font-light text-gray-900">Recent Deal Flow</h3>
                    <a href="?tab=deals" class="text-xs text-gray-400 hover:text-gray-900 border-b border-gray-200">View all deals</a>
                </div>
                <div class="space-y-4">
                    <?php
                    $deals = db()->query("SELECT * FROM deals WHERE status = 'active' ORDER BY created_at DESC LIMIT 5")->fetchAll();
                    if (empty($deals)):
                    ?>
                    <p class="text-sm text-gray-400 italic">No active opportunities at this time.</p>
                    <?php else: foreach ($deals as $deal): 
                        $color = ($deal['division_slug'] === 'capital' ? 'emerald' : ($deal['division_slug'] === 'digital' ? 'blue' : 'amber'));
                        $icon = ($deal['division_slug'] === 'capital' ? 'banknote' : ($deal['division_slug'] === 'digital' ? 'cpu' : 'sun'));
                    ?>
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-between group cursor-pointer hover:bg-white hover:shadow-md hover:scale-[1.01] transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-<?= $color ?>-50 flex items-center justify-center text-<?= $color ?>-600">
                                <i data-lucide="<?= $icon ?>" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900"><?= e($deal['title']) ?></div>
                                <div class="text-xs text-gray-400"><?= e($deal['target_raise']) ?> · <?= e($deal['region']) ?></div>
                            </div>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-gray-300 group-hover:text-gray-900 group-hover:translate-x-1 transition-all"></i>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Skill Identity Card -->
            <div class="bg-amber-50 p-8 rounded-xl border border-amber-100 shadow-sm">
                <h3 class="font-brand text-lg font-light text-amber-900 mb-4 flex items-center gap-2">
                    <i data-lucide="repeat" class="w-4 h-4 text-sky-500"></i> Skill Identity
                </h3>
                <div class="space-y-4 mb-6">
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-amber-600 mb-2">Teaching</div>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $teaching = db()->prepare("SELECT s.name FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'teach' LIMIT 3");
                            $teaching->execute([$user['id']]);
                            $teaching = $teaching->fetchAll();
                            if (empty($teaching)): echo '<span class="text-xs text-amber-400 italic">No skills listed</span>';
                            else: foreach ($teaching as $t): ?>
                                <span class="px-2 py-0.5 bg-white text-amber-700 text-[10px] font-medium rounded border border-amber-200"><?= e($t['name']) ?></span>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
                <a href="<?= site_url('profile') ?>" class="text-[10px] font-bold text-amber-600 uppercase tracking-widest hover:text-amber-800 transition">Update Identity →</a>
            </div>

            <!-- Global Ecosystem Pulse -->
            <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
                <h3 class="font-brand text-lg font-light text-gray-900 mb-6">Network Updates</h3>
                <div class="space-y-6">
                    <?php
                    $notifications = db()->prepare("SELECT * FROM notifications WHERE member_id IS NULL OR member_id = ? ORDER BY created_at DESC LIMIT 5");
                    $notifications->execute([$user['id']]);
                    $notifications = $notifications->fetchAll();
                    if (empty($notifications)):
                    ?>
                    <p class="text-xs text-gray-400 italic">No new updates.</p>
                    <?php else: foreach ($notifications as $n): ?>
                    <div class="relative pl-6 border-l border-gray-100">
                        <div class="absolute -left-[5px] top-0 w-2.5 h-2.5 rounded-full <?= $n['type'] === 'alert' ? 'bg-rose-400' : ($n['type'] === 'deal' ? 'bg-emerald-400' : 'bg-gray-200') ?>"></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-1"><?= date('d M Y', strtotime($n['created_at'])) ?></div>
                        <div class="text-sm font-medium text-gray-900 mb-0.5"><?= e($n['title']) ?></div>
                        <div class="text-xs font-light text-gray-500 leading-relaxed"><?= e($n['message']) ?></div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- The PearlX Advantage Card -->
            <div class="bg-gray-900 text-white p-8 rounded-xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:rotate-12 transition-transform">
                    <i data-lucide="sparkles" class="w-24 h-24 text-rose-400"></i>
                </div>
                <h3 class="text-lg font-light mb-4">The PearlX Advantage</h3>
                <p class="text-xs font-light text-white/60 leading-relaxed mb-6">
                    As a <?= e($user['member_class']) ?>, you have priority access to our upcoming Q3 Investment Round.
                </p>
                <a href="#" class="inline-flex items-center gap-2 text-xs font-light border-b border-white/20 pb-1 hover:border-white transition-colors">
                    View Opportunity <i data-lucide="arrow-right" class="w-3 h-3 text-gray-400"></i>
                </a>
            </div>
        </div>
    </div>
    <?php elseif ($tab === 'deals'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px]">
        <h3 class="font-brand text-2xl font-light text-gray-900 mb-8">Active Opportunities</h3>
        <p class="text-sm text-gray-500 font-light mb-8">Curated investment and partnership opportunities across the ecosystem.</p>
        <div class="grid md:grid-cols-2 gap-6">
            <?php
            $allDeals = db()->query("SELECT * FROM deals WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
            if (empty($allDeals)):
            ?>
            <div class="col-span-2 text-sm text-gray-400 italic">No active opportunities at this time.</div>
            <?php else: foreach ($allDeals as $deal):
                $tagColors = ['capital' => 'emerald', 'digital' => 'blue', 'impact' => 'rose', 'knowledge' => 'amber', 'enterprise' => 'indigo'];
                $tagColor = $tagColors[$deal['division_slug']] ?? 'gray';
            ?>
            <div class="p-6 border border-gray-100 rounded-xl hover-card">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2 py-0.5 bg-<?= $tagColor ?>-50 text-<?= $tagColor ?>-700 text-[10px] uppercase tracking-widest rounded-full"><?= e($deal['division_slug']) ?></span>
                    <span class="text-xs text-gray-400"><?= e($deal['region']) ?></span>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2"><?= e($deal['title']) ?></h4>
                <p class="text-xs text-gray-500 leading-relaxed mb-6"><?= e($deal['summary'] ?? '') ?> &middot; Target: <?= e($deal['target_raise']) ?></p>
                <button class="w-full py-2.5 bg-gray-900 text-white text-xs font-light rounded-full hover:bg-gray-800 transition">View Details</button>
            </div>
            <?php endforeach; endif; ?>
        </div>
    <?php elseif ($tab === 'knowledge'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px]">
        <h3 class="font-brand text-2xl font-light text-gray-900 mb-8">Ecosystem Knowledge</h3>
        
        <div class="grid md:grid-cols-3 gap-8">
            <?php
            $resources = db()->query("SELECT * FROM resources ORDER BY created_at DESC")->fetchAll();
            foreach ($resources as $res):
                $wallet = get_wallet($user['id']);
                $canAfford = $wallet['balance'] >= $res['credit_cost'];
                $isAccessible = $res['credit_cost'] == 0 || $canAfford; // For now, we'll just check balance
            ?>
            <div class="p-8 bg-gray-50 rounded-xl border border-gray-100 flex flex-col group hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-gray-400 group-hover:text-indigo-500 transition-colors">
                        <i data-lucide="file-text" class="w-5 h-5 text-blue-500"></i>
                    </div>
                    <?php if ($res['credit_cost'] > 0): ?>
                    <span class="px-2 py-1 bg-amber-50 text-amber-700 text-[9px] font-bold uppercase rounded-md border border-amber-100">
                        P <?= number_format($res['credit_cost'], 0) ?>
                    </span>
                    <?php else: ?>
                    <span class="px-2 py-1 bg-emerald-50 text-emerald-700 text-[9px] font-bold uppercase rounded-md border border-emerald-100">Free</span>
                    <?php endif; ?>
                </div>
                <h4 class="text-sm font-medium text-gray-900 mb-2"><?= e($res['title']) ?></h4>
                <p class="text-[10px] text-gray-400 font-light leading-relaxed mb-8"><?= e($res['summary']) ?></p>
                
                <div class="mt-auto">
                    <form action="<?= site_url('resource-action') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $res['id'] ?>">
                        <button type="submit" class="w-full py-2.5 <?= $isAccessible ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-400 cursor-not-allowed' ?> text-[10px] font-medium rounded-full transition-all">
                            <?= $res['credit_cost'] > 0 ? 'Unlock Resource' : 'Download Access' ?>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php elseif ($tab === 'governance'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px]">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="font-brand text-2xl font-light text-gray-900 mb-1">Ecosystem Governance</h3>
                <p class="text-sm text-gray-500 font-light">Direct the future of the network using your earned credits.</p>
            </div>
            <div class="text-right">
                <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Voting Power</div>
                <div class="text-xl font-brand font-light text-gray-900">P <?= number_format(get_wallet($user['id'])['balance'], 0) ?></div>
            </div>
        </div>

        <div class="space-y-6">
            <?php
            $proposals = db()->query("SELECT p.*, (SELECT SUM(weight) FROM votes WHERE proposal_id = p.id) as total_votes FROM proposals p ORDER BY p.created_at DESC")->fetchAll();
            foreach ($proposals as $prop):
                $userVoted = db()->prepare("SELECT SUM(weight) FROM votes WHERE proposal_id = ? AND member_id = ?");
                $userVoted->execute([$prop['id'], $user['id']]);
                $userWeight = $userVoted->fetchColumn() ?: 0;
            ?>
            <div class="p-8 bg-gray-50 rounded-xl border border-gray-100 flex flex-col md:flex-row gap-8 items-start group hover:bg-white hover:shadow-xl transition-all duration-300">
                <div class="flex-grow">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 text-[9px] font-bold uppercase rounded-md border border-indigo-100"><?= e($prop['category']) ?></span>
                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Ends <?= date('d M Y', strtotime($prop['ends_at'])) ?></span>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors"><?= e($prop['title']) ?></h4>
                    <p class="text-xs text-gray-500 font-light leading-relaxed mb-6"><?= e($prop['description']) ?></p>
                    
                    <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden mb-2">
                        <div class="h-full bg-emerald-500" style="width: <?= min(100, ($prop['total_votes'] / 1000) * 100) ?>%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-gray-400">
                        <span>Current Stake: <?= number_format($prop['total_votes'] ?? 0, 0) ?> Credits</span>
                        <span>Goal: 1,000 Credits</span>
                    </div>
                </div>

                <div class="w-full md:w-64 bg-white p-6 rounded-xl border border-gray-50">
                    <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-4">Your Contribution</div>
                    <div class="text-2xl font-brand font-light text-gray-900 mb-6"><?= number_format($userWeight, 0) ?> <span class="text-xs text-gray-400">Credits</span></div>
                    
                    <form action="<?= site_url('governance-action') ?>" method="POST" class="space-y-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="proposal_id" value="<?= $prop['id'] ?>">
                        <div class="relative">
                            <input type="number" name="weight" min="1" max="<?= floor(get_wallet($user['id'])['balance']) ?>" placeholder="Amount" class="w-full px-4 py-2 bg-gray-50 border border-transparent rounded-full text-xs focus:outline-none focus:bg-white focus:border-indigo-600 transition">
                        </div>
                        <button type="submit" class="w-full py-2 bg-gray-900 text-white text-[10px] font-bold uppercase rounded-full hover:bg-indigo-600 transition-colors">Cast Vote</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php elseif ($tab === 'impact'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px] relative overflow-hidden">
        <div class="absolute top-0 right-0 p-12 opacity-5 -z-10 rotate-12">
            <i data-lucide="award" class="w-64 h-64 text-amber-500"></i>
        </div>

        <div class="max-w-3xl">
            <h3 class="font-brand text-3xl font-light text-gray-900 mb-2">Your Ecosystem Impact</h3>
            <p class="text-sm text-gray-500 font-light mb-12">A personalized summary of your contributions to The PearlX network.</p>
            
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <?php
                $swapsCount = db()->prepare("SELECT COUNT(*) FROM swap_requests WHERE (requester_id = ? OR receiver_id = ?) AND status = 'completed'");
                $swapsCount->execute([$user['id'], $user['id']]);
                $swapsCount = $swapsCount->fetchColumn();

                $skillsTaught = db()->prepare("SELECT COUNT(*) FROM member_skills WHERE member_id = ? AND type = 'teach'");
                $skillsTaught->execute([$user['id']]);
                $skillsTaught = $skillsTaught->fetchColumn();

                $totalEarned = db()->prepare("SELECT SUM(amount) FROM transactions WHERE member_id = ? AND type = 'earn'");
                $totalEarned->execute([$user['id']]);
                $totalEarned = $totalEarned->fetchColumn() ?: 0;
                ?>
                <div class="p-8 bg-gray-900 text-white rounded-xl shadow-2xl">
                    <div class="text-[10px] text-white/40 uppercase tracking-widest mb-6">Knowledge Shared</div>
                    <div class="flex items-end gap-2 mb-4">
                        <span class="text-5xl font-brand font-light"><?= $swapsCount ?></span>
                        <span class="text-sm text-white/40 mb-2 uppercase tracking-widest">Swaps</span>
                    </div>
                    <p class="text-xs text-white/60 leading-relaxed italic">"Transforming expertise into community capital."</p>
                </div>

                <div class="grid grid-rows-2 gap-4">
                    <div class="p-6 bg-emerald-50 border border-emerald-100 rounded-xl">
                        <div class="text-[10px] text-emerald-600 uppercase tracking-widest mb-2">Credits Earned</div>
                        <div class="text-2xl font-brand font-light text-emerald-900">P <?= number_format($totalEarned, 0) ?></div>
                    </div>
                    <div class="p-6 bg-indigo-50 border border-indigo-100 rounded-xl">
                        <div class="text-[10px] text-indigo-600 uppercase tracking-widest mb-2">Skills Registered</div>
                        <div class="text-2xl font-brand font-light text-indigo-900"><?= $skillsTaught ?> Experts</div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h4 class="text-sm font-medium text-gray-900 mb-4 uppercase tracking-widest">Recent Milestone Timeline</h4>
                <?php
                $milestones = db()->prepare("SELECT * FROM transactions WHERE member_id = ? ORDER BY created_at DESC LIMIT 3");
                $milestones->execute([$user['id']]);
                $milestones = $milestones->fetchAll();
                foreach ($milestones as $m):
                ?>
                <div class="flex gap-6 items-start">
                    <div class="w-px h-full bg-gray-100 relative">
                        <div class="absolute top-2 -left-1 w-2 h-2 rounded-full bg-gray-300"></div>
                    </div>
                    <div class="pb-8">
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-1"><?= date('d M Y', strtotime($m['created_at'])) ?></div>
                        <div class="text-sm font-medium text-gray-900"><?= e($m['description']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-12 pt-12 border-t border-gray-100">
                <a href="<?= site_url('impact-report') ?>" target="_blank" class="inline-flex px-8 py-3 bg-gray-900 text-white text-xs font-bold rounded-full items-center gap-2 hover:bg-gray-800 transition">
                    <i data-lucide="award" class="w-4 h-4 text-amber-500"></i> View & Export Full Verified Portfolio
                </a>
            </div>
        </div>
    </div>
    <?php elseif ($tab === 'network'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px]">
        <h3 class="font-brand text-2xl font-light text-gray-900 mb-8">Member Network</h3>
        <div class="grid md:grid-cols-2 gap-6">
            <?php
            $members = db()->prepare("SELECT id, full_name, member_class FROM members WHERE id != ? ORDER BY full_name ASC LIMIT 20");
            $members->execute([$user['id']]);
            $members = $members->fetchAll();
            foreach ($members as $m):
            ?>
            <div class="p-6 border border-gray-50 rounded-xl hover:bg-gray-50 transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-brand text-sm font-light">
                            <?= substr($m['full_name'], 0, 1) ?>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900"><?= e($m['full_name']) ?></div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-widest"><?= e($m['member_class']) ?></div>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-3 mb-6">
                    <div>
                        <div class="text-[9px] uppercase tracking-tighter text-gray-400 mb-1">Teaches</div>
                        <div class="flex flex-wrap gap-1">
                            <?php
                            $mSkills = db()->prepare("SELECT s.name, s.id FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'teach'");
                            $mSkills->execute([$m['id']]);
                            $mSkills = $mSkills->fetchAll();
                            if (empty($mSkills)): echo '<span class="text-[10px] text-gray-300 italic">No skills listed</span>';
                            else: foreach ($mSkills as $ms): ?>
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[9px] font-medium rounded-full border border-emerald-100"><?= e($ms['name']) ?></span>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($mSkills)): ?>
                <button onclick="openSwapModal(<?= $m['id'] ?>, '<?= e($m['full_name']) ?>', <?= htmlspecialchars(json_encode($mSkills)) ?>)" class="w-full py-2 bg-gray-900 text-white text-[10px] font-medium rounded-full opacity-0 group-hover:opacity-100 transition-opacity">Request Swap</button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Swap Request Modal -->
    <div id="swapModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-6">
        <div class="bg-white w-full max-w-md rounded-xl p-8 shadow-2xl animate-in fade-in zoom-in duration-200">
            <h3 class="font-brand text-2xl font-light text-gray-900 mb-2">Request a Swap</h3>
            <p class="text-xs text-gray-500 mb-8">Initiate a peer-to-peer knowledge exchange with <span id="modalMemberName" class="font-bold text-gray-900"></span>.</p>
            
            <form action="<?= site_url('swap-action') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="receiver_id" id="modalReceiverId">
                <input type="hidden" name="action" value="request">

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Skill you want to learn</label>
                    <select name="skill_wanted_id" id="modalSkillWanted" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition appearance-none" required></select>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Skill you offer in return</label>
                    <select name="skill_offered_id" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition appearance-none" required>
                        <?php
                        $myTeaching = db()->prepare("SELECT s.name, s.id FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'teach'");
                        $myTeaching->execute([$user['id']]);
                        $myTeaching = $myTeaching->fetchAll();
                        foreach ($myTeaching as $mt): ?>
                            <option value="<?= $mt['id'] ?>"><?= e($mt['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Personal Message (Optional)</label>
                    <textarea name="message" rows="3" placeholder="Hi! I'd love to learn more about..." class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"></textarea>
                </div>

                <div class="flex items-center gap-3 pt-4">
                    <button type="submit" class="flex-grow py-3 bg-gray-900 text-white text-xs font-bold rounded-full shadow-lg shadow-gray-200 hover:bg-gray-800 transition">Send Request</button>
                    <button type="button" onclick="closeSwapModal()" class="px-6 py-3 border border-gray-200 text-gray-400 text-xs font-medium rounded-full hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSwapModal(id, name, skills) {
            document.getElementById('modalReceiverId').value = id;
            document.getElementById('modalMemberName').innerText = name;
            const select = document.getElementById('modalSkillWanted');
            select.innerHTML = '';
            skills.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.text = s.name;
                select.add(opt);
            });
            document.getElementById('swapModal').classList.remove('hidden');
        }
        function closeSwapModal() {
            document.getElementById('swapModal').classList.add('hidden');
        }
    </script>

    <?php elseif ($tab === 'swaps'): ?>
    <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm min-h-[400px]">
        <h3 class="font-brand text-2xl font-light text-gray-900 mb-8">My Skill Swaps</h3>
        
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Incoming Requests -->
            <div>
                <h4 class="text-[10px] uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                    <i data-lucide="arrow-down-left" class="w-3 h-3 text-rose-500"></i> Incoming Requests
                </h4>
                <div class="space-y-4">
                    <?php
                    $incoming = db()->prepare("
                        SELECT sr.*, m.full_name as requester_name, s1.name as offered_skill, s2.name as wanted_skill 
                        FROM swap_requests sr 
                        JOIN members m ON sr.requester_id = m.id 
                        JOIN skills s1 ON sr.skill_offered_id = s1.id 
                        JOIN skills s2 ON sr.skill_wanted_id = s2.id 
                        WHERE sr.receiver_id = ? AND sr.status = 'pending' 
                        ORDER BY sr.created_at DESC
                    ");
                    $incoming->execute([$user['id']]);
                    $incoming = $incoming->fetchAll();
                    if (empty($incoming)): ?>
                        <p class="text-sm text-gray-300 italic">No pending incoming requests.</p>
                    <?php else: foreach ($incoming as $req): ?>
                        <div class="p-5 bg-gray-50 border border-gray-100 rounded-xl relative overflow-hidden">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-8 h-8 rounded-full bg-gray-900 text-white flex items-center justify-center text-[10px]">
                                    <?= substr($req['requester_name'], 0, 1) ?>
                                </div>
                                <div class="text-sm font-medium text-gray-900"><?= e($req['requester_name']) ?></div>
                            </div>
                            <div class="text-xs text-gray-500 mb-4 bg-white p-3 rounded-xl border border-gray-100">
                                Wants to learn <span class="font-bold text-gray-900"><?= e($req['wanted_skill']) ?></span> in exchange for <span class="font-bold text-gray-900"><?= e($req['offered_skill']) ?></span>.
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="<?= site_url('swap-action') ?>" method="POST" class="flex-grow">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $req['id'] ?>">
                                    <input type="hidden" name="action" value="accept">
                                    <button class="w-full py-2 bg-emerald-600 text-white text-[10px] font-bold rounded-full">Accept</button>
                                </form>
                                <form action="<?= site_url('swap-action') ?>" method="POST" class="flex-grow">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $req['id'] ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button class="w-full py-2 border border-gray-200 text-gray-400 text-[10px] font-medium rounded-full">Decline</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- Active & Sent Swaps -->
            <div>
                <h4 class="text-[10px] uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                    <i data-lucide="arrow-up-right" class="w-3 h-3 text-emerald-500"></i> Active & Sent Swaps
                </h4>
                <div class="space-y-4">
                    <?php
                    $active = db()->prepare("
                        SELECT sr.*, m.full_name as peer_name, s1.name as offered_skill, s2.name as wanted_skill 
                        FROM swap_requests sr 
                        JOIN members m ON (sr.receiver_id = m.id AND sr.requester_id = ?) OR (sr.requester_id = m.id AND sr.receiver_id = ?) 
                        JOIN skills s1 ON sr.skill_offered_id = s1.id 
                        JOIN skills s2 ON sr.skill_wanted_id = s2.id 
                        WHERE m.id != ? AND sr.status != 'rejected' AND sr.status != 'cancelled'
                        ORDER BY sr.created_at DESC
                    ");
                    $active->execute([$user['id'], $user['id'], $user['id']]);
                    $active = $active->fetchAll();
                    if (empty($active)): ?>
                        <p class="text-sm text-gray-300 italic">No active swaps.</p>
                    <?php else: foreach ($active as $swap): 
                        $isRequester = $swap['requester_id'] == $user['id'];
                        $statusColor = $swap['status'] === 'accepted' ? 'emerald' : ($swap['status'] === 'pending' ? 'amber' : 'gray');
                    ?>
                        <div class="p-5 border border-gray-100 rounded-xl">
                            <div class="flex items-center justify-between mb-3">
                                <div class="text-[10px] text-gray-400 font-light">With <?= e($swap['peer_name']) ?></div>
                                <span class="px-2 py-0.5 bg-<?= $statusColor ?>-50 text-<?= $statusColor ?>-600 text-[8px] uppercase font-bold rounded-full border border-<?= $statusColor ?>-100"><?= e($swap['status']) ?></span>
                            </div>
                            <div class="text-xs text-gray-700 font-light mb-4">
                                <?= $isRequester ? 'Learning' : 'Teaching' ?> <span class="font-medium"><?= e($isRequester ? $swap['wanted_skill'] : $swap['offered_skill']) ?></span>
                            </div>
                            <?php if ($swap['status'] === 'accepted'): ?>
                            <form action="<?= site_url('swap-action') ?>" method="POST">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $swap['id'] ?>">
                                <input type="hidden" name="action" value="complete">
                                <button class="w-full py-2 bg-gray-900 text-white text-[9px] font-bold uppercase tracking-widest rounded-full hover:bg-emerald-600 transition-colors">Mark as Complete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php render_footer(); ?>
