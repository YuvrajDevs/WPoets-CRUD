<?php
/**
 * index.php — Public frontend entry point.
 * Renders the full "DelphianLogic in Action" three-column / accordion section.
 */
define('ROOT_PATH', __DIR__ . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';

// Fetch all tabs with their full slide data in a single optimized JOIN query (eliminates N+1)
$tabsWithSlides = Tab::allWithAllSlides();

include ROOT_PATH . 'partials/head.php';
include ROOT_PATH . 'partials/header.php';
?>

<main id="main-content" class="dl-section" role="main">
    <div class="container-xl">

        <!-- ─── HERO ─── -->
        <div class="dl-hero text-center">
            <h1 class="dl-hero__title">DelphianLogic in Action</h1>
            <p class="dl-hero__subtitle">
                Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo
            </p>
        </div>

        <?php if (empty($tabsWithSlides)): ?>
        <div class="text-center py-5" style="color:var(--color-gray-light)">
            No content yet. <a href="<?= BASE_URL ?>admin/" style="color:var(--color-fourth)">Add tabs and slides in Admin →</a>
        </div>
        <?php else: ?>

        <!-- ─── THREE-COLUMN BLOCK ─── -->
        <div class="dl-block" id="dl-block" role="tablist" aria-label="Service categories">

            <!-- ══ COLUMN 1: Vertical tabs (desktop) / Accordion (mobile) ══ -->
            <div class="dl-tabs" id="dl-tabs">
                <?php foreach ($tabsWithSlides as $i => $tab):
                    $isFirst  = ($i === 0);
                    $tid      = (int)$tab['id'];
                ?>
                <div class="dl-tab <?= $isFirst ? 'dl-tab--active' : '' ?>"
                     id="tab-trigger-<?= $tid ?>"
                     data-tab-id="<?= $tid ?>"
                     role="tab"
                     tabindex="<?= $isFirst ? '0' : '-1' ?>"
                     aria-selected="<?= $isFirst ? 'true' : 'false' ?>"
                     aria-controls="panel-<?= $tid ?>">

                    <img src="<?= e(BASE_URL . ($tab['icon'] ?: 'assets/icons/default.svg')) ?>"
                         alt="" class="dl-tab__icon" aria-hidden="true"
                         width="52" height="52">
                    <span class="dl-tab__label"><?= e($tab['title']) ?></span>

                    <!-- Accordion +/− toggle (visible only on mobile) -->
                    <span class="dl-tab__toggle" aria-hidden="true">
                        <svg class="dl-toggle-icon dl-toggle-icon--minus" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24" width="22" height="22" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="8" y1="12" x2="16" y2="12"/>
                        </svg>
                        <svg class="dl-toggle-icon dl-toggle-icon--plus" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24" width="22" height="22" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="16"/>
                            <line x1="8" y1="12" x2="16" y2="12"/>
                        </svg>
                    </span>

                    <!-- ── MOBILE ACCORDION PANEL (hidden on desktop via CSS) ── -->
                    <div class="dl-accordion-panel <?= $isFirst ? 'dl-accordion-panel--open' : '' ?>"
                         id="accordion-panel-<?= $tid ?>"
                         role="tabpanel"
                         aria-hidden="<?= $isFirst ? 'false' : 'true' ?>"
                         aria-labelledby="tab-trigger-<?= $tid ?>">

                        <div class="swiper dl-swiper-mobile" id="swiper-mobile-<?= $tid ?>">
                            <div class="swiper-wrapper">
                                <?php foreach ($tab['slides'] as $slide): ?>
                                <div class="swiper-slide dl-slide-mobile"
                                     style="background-image:url('<?= e(str_starts_with($slide['image_path'], 'http') ? $slide['image_path'] : BASE_URL . $slide['image_path']) ?>')">
                                    <div class="dl-slide-mobile__overlay">
                                        <?php if ($slide['badge_text']): ?>
                                        <span class="dl-slide__badge"><?= e($slide['badge_text']) ?></span>
                                        <?php endif; ?>
                                        <h2 class="dl-slide-mobile__title"><?= e($slide['title']) ?></h2>
                                        <a href="<?= e($slide['cta_link']) ?>"
                                           class="dl-slide-mobile__cta">
                                            <?= e($slide['cta_text']) ?> &rarr;
                                        </a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>

                    </div><!-- /.dl-accordion-panel -->
                </div><!-- /.dl-tab -->
                <?php endforeach; ?>
            </div><!-- /.dl-tabs -->

            <!-- ══ COLUMN 2: Content slider (desktop only) ══ -->
            <div class="dl-content-slider" id="dl-content-slider" aria-live="polite">
                <?php foreach ($tabsWithSlides as $i => $tab):
                    $isFirst = ($i === 0);
                    $tid     = (int)$tab['id'];
                ?>
                <div class="dl-tab-panel <?= $isFirst ? 'dl-tab-panel--active' : '' ?>"
                     id="panel-<?= $tid ?>"
                     data-tab-id="<?= $tid ?>"
                     role="tabpanel"
                     aria-labelledby="tab-trigger-<?= $tid ?>">

                    <div class="swiper dl-swiper-content" id="swiper-content-<?= $tid ?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($tab['slides'] as $slide): ?>
                            <div class="swiper-slide dl-slide-content">
                                <?php if ($slide['badge_text']): ?>
                                <span class="dl-slide__badge"><?= e($slide['badge_text']) ?></span>
                                <?php endif; ?>
                                <h2 class="dl-slide-content__title"><?= e($slide['title']) ?></h2>
                                <p class="dl-slide-content__desc"><?= e($slide['description']) ?></p>
                                <a href="<?= e($slide['cta_link']) ?>"
                                   class="dl-slide-content__cta">
                                    <?= e($slide['cta_text']) ?> &rarr;
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Pagination dots — only controls are in column 2 -->
                        <div class="swiper-pagination" id="pagination-content-<?= $tid ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div><!-- /.dl-content-slider -->

            <!-- ══ COLUMN 3: Synced image panel (desktop only) ══ -->
            <div class="dl-image-panel" id="dl-image-panel" aria-hidden="true">
                <?php foreach ($tabsWithSlides as $i => $tab):
                    $isFirst = ($i === 0);
                    $tid     = (int)$tab['id'];
                ?>
                <div class="dl-tab-images <?= $isFirst ? 'dl-tab-images--active' : '' ?>"
                     data-tab-id="<?= $tid ?>">
                    <div class="swiper dl-swiper-image" id="swiper-image-<?= $tid ?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($tab['slides'] as $slide): ?>
                            <div class="swiper-slide">
                                <img src="<?= e(str_starts_with($slide['image_path'], 'http') ? $slide['image_path'] : BASE_URL . $slide['image_path']) ?>"
                                     alt="<?= e($slide['title']) ?>"
                                     class="dl-image-panel__img"
                                     loading="lazy"
                                     width="430" height="420">
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div><!-- /.dl-image-panel -->

        </div><!-- /.dl-block -->
        <?php endif; ?>

    </div><!-- /.container-xl -->
</main>

<!-- Inline data: tab IDs for JS (avoids second XHR on load) -->
<script>
window.DL_TABS = <?= json_encode(
    array_map(fn($t) => ['id' => $t['id']], $tabsWithSlides),
    JSON_HEX_TAG | JSON_UNESCAPED_SLASHES
) ?>;
</script>

<?php include ROOT_PATH . 'partials/footer.php'; ?>
