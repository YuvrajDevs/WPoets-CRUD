<?php
/**
 * admin/index.php
 * Admin dashboard — summary counts + quick links.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';
require_once ROOT_PATH . 'classes/Slide.php';

$tabCount   = Tab::count();
$slideCount = Slide::count();
$pageTitle  = 'Dashboard';

include ROOT_PATH . 'admin/partials/layout_start.php';
?>

<div class="row g-4 mb-5">
    <!-- Stat: Tabs -->
    <div class="col-sm-6 col-lg-3">
        <div class="dl-card text-center">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-fourth)"><?= $tabCount ?></div>
            <div style="font-size:var(--fs-small);color:var(--color-gray)">Total Tabs</div>
            <a href="<?= BASE_URL ?>admin/tabs-list.php"
               class="dl-btn dl-btn--sm dl-btn--primary mt-3" style="margin:0 auto">Manage Tabs</a>
        </div>
    </div>
    <!-- Stat: Slides -->
    <div class="col-sm-6 col-lg-3">
        <div class="dl-card text-center">
            <div style="font-size:2.5rem;font-weight:700;color:var(--color-primary)"><?= $slideCount ?></div>
            <div style="font-size:var(--fs-small);color:var(--color-gray)">Total Slides</div>
            <a href="<?= BASE_URL ?>admin/slides-list.php"
               class="dl-btn dl-btn--sm dl-btn--primary mt-3" style="margin:0 auto">Manage Slides</a>
        </div>
    </div>
</div>

<!-- Quick links -->
<div class="dl-card">
    <div class="dl-card__header">
        <h2 class="dl-card__title">Quick Actions</h2>
    </div>
    <div class="d-flex flex-wrap gap-3">
        <a href="<?= BASE_URL ?>admin/tabs-form.php"   class="dl-btn dl-btn--primary">+ New Tab</a>
        <a href="<?= BASE_URL ?>admin/slides-form.php" class="dl-btn dl-btn--secondary">+ New Slide</a>
        <a href="<?= BASE_URL ?>" target="_blank" rel="noopener" class="dl-btn dl-btn--outline dl-btn--secondary">↗ View Frontend</a>
    </div>
</div>

<?php include ROOT_PATH . 'admin/partials/layout_end.php'; ?>
