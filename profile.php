<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
$user = auth();

$success = get_flash('success');
$error = get_flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($fullName) || empty($email)) {
        set_flash('error', 'Full name and email are required.');
        redirect('profile');
    }

    try {
        $check = db()->prepare("SELECT id FROM members WHERE email = ? AND id != ?");
        $check->execute([$email, $user['id']]);
        if ($check->fetch()) {
            set_flash('error', 'That email address is already in use by another account.');
            redirect('profile');
        }
        $stmt = db()->prepare("UPDATE members SET full_name = ?, email = ? WHERE id = ?");
        $stmt->execute([$fullName, $email, $user['id']]);
        
        // Refresh session data if needed
        $_SESSION['user_name'] = $fullName;
        
        set_flash('success', 'Profile updated successfully.');
        redirect('profile');
    } catch (Exception $e) {
        set_flash('error', 'Could not update profile. Email might be in use.');
        redirect('profile');
    }
}

render_header(
    'Profile Settings — The PearlX',
    'Manage your member profile.',
    'bg-gray-50 antialiased'
);
?>

<div class="max-w-4xl mx-auto px-6 py-12">
    <div class="mb-12">
        <a href="<?= site_url('dashboard') ?>" class="text-xs text-gray-400 hover:text-gray-900 flex items-center gap-2 mb-6 transition">
            <i data-lucide="arrow-left" class="w-3 h-3 text-gray-400"></i> Back to Dashboard
        </a>
        <h1 class="font-brand text-3xl font-light text-gray-900">Profile Settings</h1>
    </div>

    <?php if ($success): ?>
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm rounded-xl flex items-center gap-3">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i> <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-600 text-sm rounded-xl flex items-center gap-3">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i> <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-3 gap-12">
        
        <div class="space-y-6">
            <div class="p-8 bg-white border border-gray-100 rounded-xl text-center">
                <div class="w-20 h-20 rounded-full bg-gray-900 text-white flex items-center justify-center text-3xl font-light mx-auto mb-4">
                    <?= substr($user['full_name'], 0, 1) ?>
                </div>
                <div class="text-sm font-medium text-gray-900"><?= e($user['full_name']) ?></div>
                <div class="text-[10px] text-gray-400 uppercase tracking-widest mt-1"><?= e($user['member_class']) ?></div>
            </div>
            
            <div class="p-6 bg-gray-900 text-white rounded-xl">
                <h4 class="text-sm font-medium mb-2">Membership Status</h4>
                <p class="text-xs text-white/60 leading-relaxed mb-4">Your account is fully verified and compliant with The PearlX standards.</p>
                <div class="flex items-center gap-2 text-[10px] text-emerald-400 font-medium">
                    <i data-lucide="shield-check" class="w-3 h-3 text-emerald-500"></i> Active
                </div>
            </div>

            <!-- Skill Identity Summary -->
            <div class="p-8 bg-amber-50 border border-amber-100 rounded-xl">
                <h4 class="text-sm font-medium text-amber-900 mb-4 flex items-center gap-2">
                    <i data-lucide="repeat" class="w-4 h-4 text-sky-500"></i> Skill Identity
                </h4>
                <div class="space-y-4">
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-amber-600 mb-2">Teaches</div>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $teaching = db()->prepare("SELECT s.name FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'teach'");
                            $teaching->execute([$user['id']]);
                            $teaching = $teaching->fetchAll();
                            if (empty($teaching)): echo '<span class="text-xs text-amber-400 italic">None listed</span>';
                            else: foreach ($teaching as $t): ?>
                                <span class="px-2 py-1 bg-white text-amber-700 text-[10px] font-medium rounded-md border border-amber-200"><?= e($t['name']) ?></span>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-amber-600 mb-2">Learns</div>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $learning = db()->prepare("SELECT s.name FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? AND ms.type = 'learn'");
                            $learning->execute([$user['id']]);
                            $learning = $learning->fetchAll();
                            if (empty($learning)): echo '<span class="text-xs text-amber-400 italic">None listed</span>';
                            else: foreach ($learning as $l): ?>
                                <span class="px-2 py-1 bg-white text-amber-700 text-[10px] font-medium rounded-md border border-amber-200"><?= e($l['name']) ?></span>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="md:col-span-2 space-y-8">
            <!-- Basic Info Form -->
            <div class="bg-white p-10 rounded-xl border border-gray-100 shadow-sm">
                <form action="<?= site_url('profile') ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Full Name</label>
                        <input type="text" name="full_name" value="<?= e($user['full_name']) ?>" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Email Address</label>
                        <input type="email" name="email" value="<?= e($user['email']) ?>" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Member Class</label>
                        <div class="w-full px-5 py-3 bg-gray-100 border border-transparent rounded-full text-sm text-gray-500 italic">
                            <?= e($user['member_class']) ?> (Cannot be changed manually)
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-50">
                        <button type="submit" class="group inline-flex items-center gap-3 px-8 py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
                                <i data-lucide="save" class="w-3.5 h-3.5 text-white"></i>
                            </div>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Skill Management -->
            <div class="bg-white p-10 rounded-xl border border-gray-100 shadow-sm">
                <h3 class="font-brand text-xl font-light text-gray-900 mb-6">Manage Expertise</h3>
                
                <form action="<?= site_url('profile-action-skills') ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Skill</label>
                            <select name="skill_id" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition appearance-none">
                                <?php
                                $allSkills = db()->query("SELECT * FROM skills ORDER BY name ASC")->fetchAll();
                                foreach ($allSkills as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">I want to...</label>
                            <select name="type" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition appearance-none">
                                <option value="teach">Teach / Mentor</option>
                                <option value="learn">Learn / Grow</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="group w-full inline-flex items-center justify-center gap-3 px-8 py-3.5 bg-white border border-gray-200 text-gray-900 text-xs font-medium rounded-xl hover:border-gray-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                        <div class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center group-hover:bg-gray-100 transition-colors">
                            <i data-lucide="plus" class="w-3.5 h-3.5 text-indigo-500"></i>
                        </div>
                        Add Skill to Identity
                    </button>
                </form>

                <div class="mt-10 pt-10 border-t border-gray-50">
                    <h4 class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-4">Active Skills</h4>
                    <div class="space-y-3">
                        <?php
                        $mySkills = db()->prepare("SELECT ms.id, s.name, ms.type FROM member_skills ms JOIN skills s ON ms.skill_id = s.id WHERE ms.member_id = ? ORDER BY ms.type ASC");
                        $mySkills->execute([$user['id']]);
                        $mySkills = $mySkills->fetchAll();
                        if (empty($mySkills)): ?>
                            <p class="text-sm text-gray-400 italic">No skills added yet.</p>
                        <?php else: foreach ($mySkills as $ms): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-0.5 <?= $ms['type'] === 'teach' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' ?> text-[10px] uppercase tracking-widest rounded-full font-bold"><?= e($ms['type']) ?></span>
                                    <span class="text-sm font-medium text-gray-900"><?= e($ms['name']) ?></span>
                                </div>
                                <form action="<?= site_url('profile-action-skills-remove') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $ms['id'] ?>">
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4 text-rose-500"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php render_footer(); ?>
