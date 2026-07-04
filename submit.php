<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();

$slug = $_GET['slug'] ?? '';
$division = db()->prepare("SELECT * FROM divisions WHERE slug = ?");
$division->execute([$slug]);
$division = $division->fetch();

if (!$division) {
    redirect('index');
}

$success = get_flash('success');

render_header(
    "Submit Project — " . e($division['title']),
    "Submit your project for consideration by the " . e($division['title']) . " division.",
    'bg-gray-50 antialiased'
);
?>

<div class="max-w-3xl mx-auto px-6 py-20">
    <div class="mb-12">
        <a href="<?= site_url($slug) ?>" class="text-xs text-gray-400 hover:text-gray-900 flex items-center gap-2 mb-6 transition">
            <i data-lucide="arrow-left" class="w-3 h-3 text-gray-400"></i> Back to <?= e($division['title']) ?>
        </a>
        <h1 class="font-brand text-3xl font-light text-gray-900">Submit for Consideration</h1>
        <p class="text-sm text-gray-500 font-light mt-2">Partner with the <?= e($division['title']) ?> ecosystem.</p>
    </div>

    <?php if ($success): ?>
        <div class="p-10 bg-white border border-gray-100 rounded-3xl text-center shadow-xl shadow-gray-200/50">
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-6">
                <i data-lucide="check" class="w-8 h-8 text-emerald-500"></i>
            </div>
            <h2 class="text-2xl font-light text-gray-900 mb-4">Submission Received</h2>
            <p class="text-sm text-gray-500 leading-relaxed mb-8">
                Your proposal has been securely transmitted to the <?= e($division['title']) ?> review committee. You will receive a status update via your member dashboard within 5-7 business days.
            </p>
            <a href="<?= site_url('dashboard') ?>" class="group inline-flex items-center gap-3 px-8 py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-white"></i>
                </div>
                Return to Dashboard
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white p-10 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-10 opacity-5 pointer-events-none">
                <i data-lucide="<?= e($division['icon']) ?>" class="w-32 h-32"></i>
            </div>
            
            <form action="<?= site_url('submit-action') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="slug" value="<?= e($slug) ?>">
                
                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Project / Venture Name</label>
                    <input type="text" name="project_name" required placeholder="e.g. Nile Solar Collective" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Executive Summary</label>
                    <textarea name="summary" required rows="4" placeholder="Briefly describe the vision and current stage..." class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-3xl text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition resize-none"></textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Primary Region</label>
                        <input type="text" name="region" required placeholder="e.g. East Africa" class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-widest text-gray-400 ml-4">Link to Deck / Brief (Optional)</label>
                        <input type="url" name="link" placeholder="https://..." class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-full text-sm focus:outline-none focus:bg-white focus:border-gray-900 transition">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="group w-full inline-flex items-center justify-center gap-3 px-8 py-3.5 bg-gray-900 text-white text-sm font-light rounded-xl hover:bg-gray-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center group-hover:bg-white/20 transition-colors">
                            <i data-lucide="send" class="w-3.5 h-3.5 text-sky-400"></i>
                        </div>
                        Submit Proposal
                    </button>
                    <p class="text-[10px] text-gray-400 text-center mt-4 italic">
                        All submissions are protected by The PearlX non-disclosure and ethical compliance framework.
                    </p>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php render_footer(); ?>
