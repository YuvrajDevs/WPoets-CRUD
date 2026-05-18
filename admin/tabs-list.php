<?php
/**
 * admin/tabs-list.php
 * List all tabs with edit / delete actions.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';

$tabs      = Tab::all();
$pageTitle = 'Tabs';

include ROOT_PATH . 'admin/partials/layout_start.php';
?>

<div class="dl-card">
    <div class="dl-card__header">
        <h2 class="dl-card__title">All Tabs (<?= count($tabs) ?>)</h2>
        <a href="<?= BASE_URL ?>admin/tabs-form.php" class="dl-btn dl-btn--primary dl-btn--sm">+ New Tab</a>
    </div>

    <?php if (empty($tabs)): ?>
        <p style="color:var(--color-gray);font-size:var(--fs-small)">No tabs yet. <a href="<?= BASE_URL ?>admin/tabs-form.php">Create one.</a></p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="dl-table">
            <thead>
                <tr>
                    <th style="width:48px">#</th>
                    <th style="width:60px">Icon</th>
                    <th>Title</th>
                    <th style="width:80px">Order</th>
                    <th>Created</th>
                    <th style="width:130px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tabs as $tab): ?>
                <tr>
                    <td><?= (int)$tab['id'] ?></td>
                    <td>
                        <?php if ($tab['icon']): ?>
                        <img src="<?= e(BASE_URL . $tab['icon']) ?>"
                             alt="" width="36" height="36"
                             style="object-fit:contain"
                             onerror="this.style.display='none'">
                        <?php else: ?>
                        <span style="color:var(--color-gray-light);font-size:var(--fs-smaller)">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:var(--fw-semibold)"><?= e($tab['title']) ?></td>
                    <td><?= (int)$tab['sort_order'] ?></td>
                    <td style="color:var(--color-gray);font-size:var(--fs-smaller)">
                        <?= date('d M Y', strtotime($tab['created_at'])) ?>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>admin/tabs-form.php?id=<?= (int)$tab['id'] ?>"
                           class="dl-btn dl-btn--sm dl-btn--secondary">Edit</a>

                        <form method="POST"
                              action="<?= BASE_URL ?>admin/tabs-delete.php"
                              style="display:inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$tab['id'] ?>">
                            <button type="submit"
                                    class="dl-btn dl-btn--sm dl-btn--danger"
                                    data-confirm="Delete tab '<?= e(addslashes($tab['title'])) ?>' and ALL its slides? This cannot be undone.">
                                Delete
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
