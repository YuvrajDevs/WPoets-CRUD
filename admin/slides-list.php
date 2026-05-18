<?php
/**
 * admin/slides-list.php
 * List all slides, grouped by tab, with tab filter and actions.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';
require_once ROOT_PATH . 'classes/Slide.php';

$tabs         = Tab::all();
$filterTabId  = isset($_GET['tab_id']) ? (int)$_GET['tab_id'] : 0;
$slides       = $filterTabId > 0
              ? Slide::byTab($filterTabId)
              : Slide::allWithTab();

$pageTitle = 'Slides';
include ROOT_PATH . 'admin/partials/layout_start.php';
?>

<div class="dl-card">
    <div class="dl-card__header">
        <h2 class="dl-card__title">All Slides (<?= count($slides) ?>)</h2>
        <a href="<?= BASE_URL ?>admin/slides-form.php" class="dl-btn dl-btn--primary dl-btn--sm">+ New Slide</a>
    </div>

    <!-- Tab filter -->
    <form method="GET" class="d-flex align-items-center gap-3 mb-4" style="flex-wrap:wrap">
        <label class="dl-label mb-0" for="tab-filter">Filter by Tab:</label>
        <select id="tab-filter" name="tab_id" class="dl-select" style="width:auto;min-width:180px">
            <option value="0" <?= $filterTabId === 0 ? 'selected' : '' ?>>All Tabs</option>
            <?php foreach ($tabs as $t): ?>
            <option value="<?= (int)$t['id'] ?>" <?= $filterTabId === (int)$t['id'] ? 'selected' : '' ?>>
                <?= e($t['title']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="dl-btn dl-btn--sm dl-btn--secondary">Filter</button>
        <?php if ($filterTabId > 0): ?>
        <a href="<?= BASE_URL ?>admin/slides-list.php" class="dl-btn dl-btn--sm dl-btn--outline dl-btn--secondary">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($slides)): ?>
        <p style="color:var(--color-gray);font-size:var(--fs-small)">
            No slides yet. <a href="<?= BASE_URL ?>admin/slides-form.php">Create one.</a>
        </p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="dl-table">
            <thead>
                <tr>
                    <th style="width:48px">#</th>
                    <th style="width:76px">Image</th>
                    <th>Title</th>
                    <th>Tab</th>
                    <th>Badge</th>
                    <th style="width:70px">Order</th>
                    <th style="width:130px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($slides as $slide): ?>
                <tr>
                    <td><?= (int)$slide['id'] ?></td>
                    <td>
                        <?php if ($slide['image_path']): ?>
                        <img src="<?= e(str_starts_with($slide['image_path'], 'http') ? $slide['image_path'] : BASE_URL . $slide['image_path']) ?>"
                             alt="" class="dl-thumb"
                             onerror="this.style.display='none'">
                        <?php else: ?>
                        <span style="color:var(--color-gray-light);font-size:var(--fs-smaller)">No image</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:var(--fw-semibold);max-width:260px">
                        <span title="<?= e($slide['title']) ?>"
                              style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= e($slide['title']) ?>
                        </span>
                    </td>
                    <td>
                        <span style="font-size:var(--fs-smaller);background:var(--color-gray-white);
                                     padding:2px 8px;border-radius:var(--br-50);color:var(--color-gray-dark)">
                            <?= e($slide['tab_title'] ?? '') ?>
                        </span>
                    </td>
                    <td style="font-size:var(--fs-smaller);color:var(--color-gray)">
                        <?= e($slide['badge_text']) ?>
                    </td>
                    <td><?= (int)$slide['sort_order'] ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>admin/slides-form.php?id=<?= (int)$slide['id'] ?>"
                           class="dl-btn dl-btn--sm dl-btn--secondary">Edit</a>

                        <form method="POST"
                              action="<?= BASE_URL ?>admin/slides-delete.php"
                              style="display:inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$slide['id'] ?>">
                            <button type="submit"
                                    class="dl-btn dl-btn--sm dl-btn--danger"
                                    data-confirm="Delete this slide permanently?">
                                Del
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . 'admin/partials/layout_end.php'; ?>
