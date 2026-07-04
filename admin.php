<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_admin();
$user = auth();

$section = $_GET['view'] ?? 'dashboard';
$success = get_flash('success');
$error = get_flash('error');

// Statistics
$memberCount = db()->query("SELECT COUNT(*) FROM members")->fetchColumn();
$submissionCount = db()->query("SELECT COUNT(*) FROM submissions WHERE status = 'pending'")->fetchColumn();
$dealCount = db()->query("SELECT COUNT(*) FROM deals WHERE status = 'active'")->fetchColumn();

render_header(
    'Admin Control Center — The PearlX',
    'Manage members, submissions, and ecosystem content.',
    'bg-gray-50 antialiased'
);
?>

<div class="flex min-h-screen">
    <!-- Admin Sidebar -->
    <div class="w-64 bg-gray-900 text-white flex-shrink-0 p-8">
        <div class="flex items-center gap-2 mb-12">
            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                <i data-lucide="shield" class="w-4 h-4 text-white"></i>
            </div>
            <div class="font-brand text-sm tracking-tight">PX Control</div>
        </div>
        
        <nav class="space-y-6">
            <a href="?view=dashboard" class="flex items-center gap-3 text-sm font-light <?= $section === 'dashboard' ? 'text-white' : 'text-white/40 hover:text-white' ?> transition">
                <i data-lucide="layout-grid" class="w-4 h-4 text-gray-400"></i> Dashboard
            </a>
            <a href="?view=members" class="flex items-center gap-3 text-sm font-light <?= $section === 'members' ? 'text-white' : 'text-white/40 hover:text-white' ?> transition">
                <i data-lucide="users" class="w-4 h-4 text-indigo-500"></i> Members
            </a>
            <a href="?view=submissions" class="flex items-center gap-3 text-sm font-light <?= $section === 'submissions' ? 'text-white' : 'text-white/40 hover:text-white' ?> transition">
                <i data-lucide="inbox" class="w-4 h-4 text-indigo-500"></i> Submissions
                <?php if ($submissionCount > 0): ?>
                    <span class="ml-auto w-4 h-4 bg-rose-500 text-[10px] flex items-center justify-center rounded-full"><?= $submissionCount ?></span>
                <?php endif; ?>
            </a>
            <a href="?view=deals" class="flex items-center gap-3 text-sm font-light <?= $section === 'deals' ? 'text-white' : 'text-white/40 hover:text-white' ?> transition">
                <i data-lucide="trending-up" class="w-4 h-4 text-violet-500"></i> Deals
            </a>
            <a href="?view=resources" class="flex items-center gap-3 text-sm font-light <?= $section === 'resources' ? 'text-white' : 'text-white/40 hover:text-white' ?> transition">
                <i data-lucide="book-open" class="w-4 h-4 text-gray-400"></i> Resources
            </a>
            <div class="pt-6 border-t border-white/5 mt-6">
                <a href="<?= site_url('dashboard') ?>" class="flex items-center gap-3 text-xs text-white/40 hover:text-white transition">
                    <i data-lucide="arrow-left" class="w-3 h-3 text-gray-400"></i> Back to Site
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Admin Content -->
    <div class="flex-grow p-12">
        
        <header class="flex items-center justify-between mb-12">
            <div>
                <h1 class="text-3xl font-brand font-light text-gray-900">Admin <?= ucfirst($section) ?></h1>
                <p class="text-sm text-gray-400 font-light mt-1">Management and ecosystem oversight.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <div class="text-sm font-medium text-gray-900"><?= e($user['full_name']) ?></div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-widest">Master Admin</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-gray-200 border border-gray-100"></div>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-2xl flex items-center gap-3">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i> <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-700 text-sm rounded-2xl flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i> <?= e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($section === 'dashboard'): ?>
        <div class="grid grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-2">Total Members</div>
                <div class="text-4xl font-light text-gray-900"><?= $memberCount ?></div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-2">Pending Submissions</div>
                <div class="text-4xl font-light text-gray-900"><?= $submissionCount ?></div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-2">Active Deals</div>
                <div class="text-4xl font-light text-gray-900"><?= $dealCount ?></div>
            </div>
        </div>

        <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm">
            <h3 class="font-brand text-xl font-light text-gray-900 mb-8">Recent Submissions</h3>
            <div class="space-y-4">
                <?php
                $recentSub = db()->query("SELECT s.*, m.full_name FROM submissions s JOIN members m ON s.member_id = m.id ORDER BY s.created_at DESC LIMIT 5")->fetchAll();
                if (empty($recentSub)):
                ?>
                <p class="text-sm text-gray-400 italic">No project submissions yet.</p>
                <?php else: foreach ($recentSub as $s): ?>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                    <div>
                        <div class="text-sm font-medium text-gray-900"><?= e($s['project_name']) ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest"><?= e($s['full_name']) ?> · <?= e($s['region']) ?></div>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 text-amber-600 text-[10px] uppercase rounded-full"><?= e($s['status']) ?></span>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <?php elseif ($section === 'members'): ?>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-[10px] uppercase tracking-widest text-gray-400">Name</th>
                        <th class="px-8 py-4 text-[10px] uppercase tracking-widest text-gray-400">Email</th>
                        <th class="px-8 py-4 text-[10px] uppercase tracking-widest text-gray-400">Class</th>
                        <th class="px-8 py-4 text-[10px] uppercase tracking-widest text-gray-400">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    <?php
                    $members = db()->query("SELECT * FROM members ORDER BY created_at DESC")->fetchAll();
                    foreach ($members as $m):
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-4 text-gray-900 font-medium"><?= e($m['full_name']) ?></td>
                        <td class="px-8 py-4 text-gray-500 font-light"><?= e($m['email']) ?></td>
                        <td class="px-8 py-4"><span class="px-2.5 py-0.5 bg-gray-100 text-gray-600 text-[10px] rounded-full"><?= e($m['member_class']) ?></span></td>
                        <td class="px-8 py-4 text-gray-400 text-xs"><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($section === 'submissions'): ?>
        <div class="space-y-6">
            <?php
            $subs = db()->query("SELECT s.*, m.full_name, m.email FROM submissions s JOIN members m ON s.member_id = m.id ORDER BY s.created_at DESC")->fetchAll();
            foreach ($subs as $s):
            ?>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="text-xl font-brand font-light text-gray-900"><?= e($s['project_name']) ?></h4>
                        <p class="text-xs text-gray-400 font-light">Submitted by <?= e($s['full_name']) ?> (<?= e($s['email']) ?>)</p>
                    </div>
                    <span class="px-3 py-1 bg-gray-900 text-white text-[10px] uppercase rounded-full tracking-widest"><?= e($s['status']) ?></span>
                </div>
                <div class="bg-gray-50 p-6 rounded-2xl mb-6">
                    <p class="text-sm font-light text-gray-600 leading-relaxed"><?= nl2br(e($s['summary'])) ?></p>
                </div>
                <div class="flex items-center gap-4">
                    <form method="POST" action="<?= site_url('admin-action') ?>" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><input type="hidden" name="status" value="approved"><button class="px-6 py-2 bg-emerald-600 text-white text-[10px] uppercase font-medium rounded-full">Approve</button></form> <form method="POST" action="<?= site_url('admin-action') ?>" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><input type="hidden" name="status" value="rejected"><button class="px-6 py-2 bg-rose-600 text-white text-[10px] uppercase font-medium rounded-full">Reject</button></form>
                    <?php if ($s['link']): ?>
                        <a href="<?= e($s['link']) ?>" target="_blank" class="text-xs text-gray-400 hover:text-gray-900 underline ml-auto">View Attachments</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($section === 'deals'): ?>
        <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm mb-12">
            <h3 class="font-brand text-xl font-light text-gray-900 mb-8">Post New Deal</h3>
            <form action="<?= site_url('admin-action') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create_deal">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Division</label>
                        <select name="division_slug" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm appearance-none focus:outline-none focus:bg-white focus:border-gray-900 transition">
                            <option value="capital">PearlX Capital</option>
                            <option value="enterprise">PearlX Enterprise</option>
                            <option value="digital">PearlX Digital</option>
                            <option value="impact">PearlX Impact</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Deal Title</label>
                        <input type="text" name="title" required class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Region</label>
                        <input type="text" name="region" required class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Target Raise</label>
                        <input type="text" name="target_raise" required class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Deal Summary</label>
                    <textarea name="summary" rows="3" required class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-3xl text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"></textarea>
                </div>
                <button type="submit" class="px-8 py-3 bg-gray-900 text-white text-xs font-bold rounded-full">Publish Opportunity</button>
            </form>
        </div>

        <?php elseif ($section === 'resources'): ?>
        <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm mb-12">
            <h3 class="font-brand text-xl font-light text-gray-900 mb-8">Add Research Resource</h3>
            <form action="<?= site_url('admin-action') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create_resource">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Division</label>
                        <select name="division_slug" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm appearance-none focus:outline-none focus:bg-white focus:border-gray-900 transition">
                            <option value="knowledge">PearlX Knowledge</option>
                            <option value="capital">PearlX Capital</option>
                            <option value="impact">PearlX Impact</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Resource Title</label>
                        <input type="text" name="title" required class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Credit Cost (P)</label>
                        <input type="number" step="0.01" name="credit_cost" value="0.00" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Min. Member Class</label>
                        <select name="min_member_class" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm appearance-none focus:outline-none focus:bg-white focus:border-gray-900 transition">
                            <option value="Professional">Professional</option>
                            <option value="Investor">Investor</option>
                            <option value="Entrepreneur">Entrepreneur</option>
                            <option value="Founding Partner">Founding Partner</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Summary</label>
                    <textarea name="summary" rows="3" required class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-3xl text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"></textarea>
                </div>
                <button type="submit" class="px-8 py-3 bg-gray-900 text-white text-xs font-bold rounded-full">Add Resource</button>
            </form>
        </div>

        <?php elseif ($section === 'divisions'): ?>
        <div class="space-y-6">
            <?php
            $divs = db()->query("SELECT * FROM divisions")->fetchAll();
            foreach ($divs as $d):
            ?>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center text-gray-400">
                        <i data-lucide="<?= e($d['icon']) ?>" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-brand font-light text-gray-900"><?= e($d['title']) ?></h4>
                        <p class="text-xs text-gray-400 font-light italic"><?= e($d['slug']) ?></p>
                    </div>
                </div>
                <a href="?view=edit_division&slug=<?= e($d['slug']) ?>" class="px-6 py-2 border border-gray-200 text-gray-600 text-[10px] uppercase font-medium rounded-full hover:border-gray-900 hover:text-gray-900 transition">Edit Content</a>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($section === 'edit_division'): 
            $editSlug = $_GET['slug'] ?? '';
            $d = db()->prepare("SELECT * FROM divisions WHERE slug = ?");
            $d->execute([$editSlug]);
            $d = $d->fetch();
            if (!$d) redirect('admin?view=divisions');
        ?>
        <div class="max-w-4xl bg-white p-10 rounded-3xl border border-gray-100 shadow-sm">
            <form action="<?= site_url('admin-action') ?>" method="POST" class="space-y-8">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update_division">
                <input type="hidden" name="slug" value="<?= e($d['slug']) ?>">
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Division Title</label>
                        <input type="text" name="title" value="<?= e($d['title']) ?>" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Icon (Lucide name)</label>
                        <input type="text" name="icon" value="<?= e($d['icon']) ?>" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Hero Tagline</label>
                    <input type="text" name="hero_tagline" value="<?= e($d['hero_tagline']) ?>" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Meta Description</label>
                    <textarea name="description" rows="3" class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-3xl text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"><?= e($d['description']) ?></textarea>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Content JSON</label>
                    <textarea name="content_json" rows="12" class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-3xl text-xs font-mono focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"><?= e($d['content_json']) ?></textarea>
                    <p class="text-[10px] text-gray-400 ml-4">Raw JSON structure for pillars, criteria, and features.</p>
                </div>

                <div class="pt-6 border-t border-gray-50 flex items-center gap-4">
                    <button type="submit" class="px-10 py-4 bg-gray-900 text-white text-sm font-light rounded-full hover:bg-gray-800 shadow-lg shadow-gray-200/50 transition flex items-center justify-center gap-2">
                        Update Division <i data-lucide="save" class="w-4 h-4 text-gray-400"></i>
                    </button>
                    <a href="?view=divisions" class="text-xs text-gray-400 hover:text-gray-900">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php render_footer(); ?>
