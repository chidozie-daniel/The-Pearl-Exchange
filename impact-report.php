<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
$user = auth();

// Stats calculation
$swapsCount = db()->prepare("SELECT COUNT(*) FROM swap_requests WHERE (requester_id = ? OR receiver_id = ?) AND status = 'completed'");
$swapsCount->execute([$user['id'], $user['id']]);
$swapsCount = $swapsCount->fetchColumn();

$skillsTaught = db()->prepare("SELECT ms.*, s.name as skill_name FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'teach'");
$skillsTaught->execute([$user['id']]);
$skillsTaught = $skillsTaught->fetchAll();

$totalEarned = db()->prepare("SELECT SUM(amount) FROM transactions WHERE member_id = ? AND type = 'earn'");
$totalEarned->execute([$user['id']]);
$totalEarned = $totalEarned->fetchColumn() ?: 0;

$totalSpent = db()->prepare("SELECT SUM(amount) FROM transactions WHERE member_id = ? AND type = 'spend'");
$totalSpent->execute([$user['id']]);
$totalSpent = $totalSpent->fetchColumn() ?: 0;

$governanceVotes = db()->prepare("SELECT COUNT(*) FROM votes WHERE member_id = ?");
$governanceVotes->execute([$user['id']]);
$governanceVotes = $governanceVotes->fetchColumn();

// Layout variables
$pageTitle = "Verified Impact Report — " . $user['full_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Sora', sans-serif; }
        body { font-family: 'Inter', sans-serif; color: #111827; }
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; margin: 0; }
            .report-card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-gray-50 antialiased p-6 md:p-12">

    <div class="max-w-4xl mx-auto bg-white shadow-2xl rounded-[2.5rem] overflow-hidden border border-gray-100 report-card">
        
        <!-- Report Header -->
        <div class="bg-gray-900 text-white p-12 md:p-16 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-12 opacity-10">
                <i data-lucide="award" class="w-64 h-64 text-amber-500"></i>
            </div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center backdrop-blur-sm">
                        <i data-lucide="shell" class="w-5 h-5 text-white"></i>
                    </div>
                    <div class="font-brand text-lg font-light tracking-widest uppercase">The PearlX</div>
                </div>

                <h1 class="font-brand text-4xl md:text-5xl font-light mb-4">Impact Portfolio</h1>
                <div class="flex flex-wrap items-center gap-6 text-sm text-white/60 font-light">
                    <div class="flex items-center gap-2">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400"></i> <?= e($user['full_name']) ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i> <?= e($user['member_class']) ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i> Issued: <?= date('F d, Y') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-12 md:p-16 space-y-16">
            
            <!-- Summary Grid -->
            <div>
                <h2 class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-8 flex items-center gap-3">
                    <span class="w-12 h-px bg-gray-200"></span> Executive Summary
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="space-y-1">
                        <div class="text-3xl font-brand font-light"><?= $swapsCount ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Knowledge Swaps</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-brand font-light"><?= count($skillsTaught) ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Expertise Pillars</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-brand font-light">P <?= number_format($totalEarned, 0) ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Credits Earned</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-brand font-light"><?= $governanceVotes ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">Governance Votes</div>
                    </div>
                </div>
            </div>

            <!-- Deep Dive: Knowledge Capital -->
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="font-brand text-xl font-light text-gray-900 mb-6">Knowledge Capital</h3>
                    <p class="text-sm text-gray-500 font-light leading-relaxed mb-8">
                        Your contribution to the peer-learning ecosystem through the SkillSwap handshake mechanism. Each swap represents a verified transfer of professional expertise.
                    </p>
                    <div class="space-y-3">
                        <?php foreach ($skillsTaught as $s): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <span class="text-xs font-medium text-gray-900"><?= e($s['skill_name']) ?></span>
                            <span class="text-[10px] text-emerald-600 font-bold uppercase">Expert</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-emerald-50 rounded-[2rem] p-8 border border-emerald-100 flex flex-col justify-center text-center">
                    <div class="w-16 h-16 rounded-full bg-white mx-auto flex items-center justify-center mb-6 shadow-sm">
                        <i data-lucide="zap" class="w-8 h-8 text-emerald-500"></i>
                    </div>
                    <div class="text-4xl font-brand font-light text-emerald-900 mb-2"><?= $swapsCount ?></div>
                    <div class="text-[10px] text-emerald-600 uppercase tracking-[0.2em] font-medium">Successful Exchanges</div>
                    <div class="mt-6 pt-6 border-t border-emerald-100/50">
                        <p class="text-xs text-emerald-800/60 font-light italic">"Verified peer-to-peer impact."</p>
                    </div>
                </div>
            </div>

            <!-- Economic Participation -->
            <div>
                <h3 class="font-brand text-xl font-light text-gray-900 mb-8">Economic Participation</h3>
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100">
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-light text-gray-400">Total Credits Flow</span>
                                <span class="text-xs font-medium text-gray-900">P <?= number_format($totalEarned + $totalSpent, 2) ?></span>
                            </div>
                            <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden mb-8">
                                <div class="h-full bg-gray-900" style="width: <?= $totalEarned > 0 ? ($totalEarned / ($totalEarned + $totalSpent) * 100) : 0 ?>%"></div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-gray-900"></div>
                                    <span class="text-[10px] text-gray-400 uppercase tracking-widest">Earned (Contribution)</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-gray-200"></div>
                                    <span class="text-[10px] text-gray-400 uppercase tracking-widest">Spent (Resource Unlock)</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500 font-light leading-relaxed">
                                You have successfully reinvested <?= number_format($totalSpent, 0) ?> credits into ecosystem knowledge, accelerating the internal velocity of value.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Compliance -->
            <div class="pt-12 border-t border-gray-100 flex flex-col md:flex-row justify-between items-end gap-8">
                <div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-2">Verification Hash</div>
                    <div class="text-[9px] font-mono text-gray-300 break-all"><?= hash('sha256', $user['id'] . time() . 'impact-report') ?></div>
                </div>
                <div class="text-right">
                    <div class="w-24 h-24 bg-gray-50 rounded-xl mb-4 ml-auto border border-gray-100 flex items-center justify-center italic text-[10px] text-gray-300">QR Code Seal</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-widest">Verified by Pearl Governance</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="max-w-4xl mx-auto mt-8 flex justify-between items-center no-print">
        <a href="<?= site_url('dashboard?tab=impact') ?>" class="text-sm font-light text-gray-400 hover:text-gray-900 transition flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-4 h-4 text-gray-400"></i> Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-8 py-3 bg-gray-900 text-white text-xs font-bold rounded-full shadow-xl hover:scale-105 transition-all flex items-center gap-2">
            <i data-lucide="printer" class="w-4 h-4 text-gray-400"></i> Print Official Report
        </button>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
