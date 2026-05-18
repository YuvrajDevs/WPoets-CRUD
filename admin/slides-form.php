<?php
/**
 * admin/slides-form.php
 * Create (GET) / Edit (GET ?id=N) / Process (POST) a Slide.
 * PRG pattern: POST → redirect on success.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';
require_once ROOT_PATH . 'classes/Slide.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// ── Determine mode ───────────────────────────────────────
$id       = isset($_GET['id'])  ? (int)$_GET['id']
          : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$isEdit   = $id > 0;
$existing = $isEdit ? Slide::find($id) : null;

if ($isEdit && !$existing) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Slide not found.'];
    redirect(BASE_URL . 'admin/slides-list.php');
}

$tabs   = Tab::all();
$errors = [];

// Pre-fill defaults
$preTabId  = isset($_GET['tab_id']) ? (int)$_GET['tab_id'] : 0;
$values = [
    'tab_id'      => $existing['tab_id']      ?? $preTabId,
    'badge_text'  => $existing['badge_text']  ?? '',
    'title'       => $existing['title']       ?? '',
    'description' => $existing['description'] ?? '',
    'cta_text'    => $existing['cta_text']    ?? 'Learn More',
    'cta_link'    => $existing['cta_link']    ?? '#',
    'image_path'  => $existing['image_path']  ?? '',
    'sort_order'  => $existing['sort_order']  ?? 0,
];

// ── Handle POST ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $values = [
        'tab_id'      => (int)($_POST['tab_id']      ?? 0),
        'badge_text'  => trim($_POST['badge_text']  ?? ''),
        'title'       => trim($_POST['title']        ?? ''),
        'description' => trim($_POST['description']  ?? ''),
        'cta_text'    => trim($_POST['cta_text']     ?? 'Learn More'),
        'cta_link'    => trim($_POST['cta_link']     ?? '#'),
        'image_path'  => trim($_POST['image_path']   ?? ($existing['image_path'] ?? '')),
        'sort_order'  => (int)($_POST['sort_order']  ?? 0),
    ];

    // Handle image upload
    if (!empty($_FILES['image_upload']['name'])) {
        try {
            $values['image_path'] = Slide::handleImageUpload($_FILES['image_upload']);
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    // Validate
    $validationErrors = Slide::validate($values);
    $errors = array_merge($errors, $validationErrors);

    // Verify tab exists
    if ($values['tab_id'] > 0 && !Tab::exists($values['tab_id'])) {
        $errors[] = 'The selected tab does not exist.';
    }

    if (empty($errors)) {
        $data = [
            'tab_id'      => $values['tab_id'],
            'badge_text'  => $values['badge_text'],
            'title'       => $values['title'],
            'description' => $values['description'],
            'cta_text'    => $values['cta_text'],
            'cta_link'    => $values['cta_link'],
            'image_path'  => $values['image_path'],
            'sort_order'  => $values['sort_order'],
        ];

        if ($isEdit) {
            Slide::update($id, $data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Slide updated successfully.'];
        } else {
            Slide::create($data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Slide created successfully.'];
        }
        redirect(BASE_URL . 'admin/slides-list.php?tab_id=' . $values['tab_id']);
    }
}

$pageTitle = $isEdit ? 'Edit Slide' : 'New Slide';
include ROOT_PATH . 'admin/partials/layout_start.php';
?>

<div class="dl-card" style="max-width:760px">
    <div class="dl-card__header">
        <h2 class="dl-card__title"><?= $isEdit ? 'Edit Slide' : 'Create Slide' ?></h2>
        <a href="<?= BASE_URL ?>admin/slides-list.php" class="dl-btn dl-btn--sm dl-btn--outline dl-btn--secondary">← Back</a>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="dl-alert dl-alert--danger">
        <strong>Please fix the following:</strong>
        <ul style="margin:.5em 0 0 1.2em;padding:0">
            <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= BASE_URL ?>admin/slides-form.php"
          enctype="multipart/form-data"
          novalidate>
        <?= csrfField() ?>
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>
        <!-- Preserve existing image path when no new upload -->
        <input type="hidden" name="image_path" value="<?= e($values['image_path']) ?>">

        <!-- Tab assignment -->
        <div class="dl-form-group">
            <label class="dl-label" for="f-tab">Assign to Tab <span style="color:var(--color-danger)">*</span></label>
            <select id="f-tab" name="tab_id" class="dl-select" required>
                <option value="">— Select a Tab —</option>
                <?php foreach ($tabs as $t): ?>
                <option value="<?= (int)$t['id'] ?>"
                    <?= (int)$values['tab_id'] === (int)$t['id'] ? 'selected' : '' ?>>
                    <?= e($t['title']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-3">
            <!-- Badge -->
            <div class="col-sm-8">
                <div class="dl-form-group mb-0">
                    <label class="dl-label" for="f-badge">Badge Text</label>
                    <input id="f-badge" name="badge_text" type="text" class="dl-input"
                           value="<?= e($values['badge_text']) ?>"
                           maxlength="120"
                           placeholder="e.g. DIGITAL LEARNING INFRASTRUCTURE">
                    <small style="color:var(--color-gray);font-size:var(--fs-smaller)">Displayed above the slide title in uppercase.</small>
                </div>
            </div>
            <!-- Sort order -->
            <div class="col-sm-4">
                <div class="dl-form-group mb-0">
                    <label class="dl-label" for="f-order">Sort Order</label>
                    <input id="f-order" name="sort_order" type="number" class="dl-input"
                           value="<?= (int)$values['sort_order'] ?>" min="0" max="999">
                </div>
            </div>
        </div>

        <!-- Title -->
        <div class="dl-form-group mt-3">
            <label class="dl-label" for="f-title">Slide Title <span style="color:var(--color-danger)">*</span></label>
            <input id="f-title" name="title" type="text" class="dl-input"
                   value="<?= e($values['title']) ?>"
                   maxlength="255" required
                   placeholder="e.g. Usability enhancement and Training for Transaction Portal">
        </div>

        <!-- Description -->
        <div class="dl-form-group">
            <label class="dl-label" for="f-desc">Description <span style="color:var(--color-danger)">*</span></label>
            <textarea id="f-desc" name="description" class="dl-textarea" required
                      placeholder="Short paragraph supporting the slide title..."><?= e($values['description']) ?></textarea>
        </div>

        <div class="row g-3">
            <!-- CTA Text -->
            <div class="col-sm-5">
                <div class="dl-form-group mb-0">
                    <label class="dl-label" for="f-cta-text">CTA Button Text</label>
                    <input id="f-cta-text" name="cta_text" type="text" class="dl-input"
                           value="<?= e($values['cta_text']) ?>"
                           maxlength="80" placeholder="Learn More">
                </div>
            </div>
            <!-- CTA Link -->
            <div class="col-sm-7">
                <div class="dl-form-group mb-0">
                    <label class="dl-label" for="f-cta-link">CTA URL</label>
                    <input id="f-cta-link" name="cta_link" type="text" class="dl-input"
                           value="<?= e($values['cta_link']) ?>"
                           maxlength="500" placeholder="https://... or #">
                </div>
            </div>
        </div>

        <!-- Image upload -->
        <div class="dl-form-group mt-3">
            <label class="dl-label" for="image-upload">Slide Image (JPEG / PNG / WebP)</label>
            <input id="image-upload" name="image_upload" type="file"
                   class="dl-input" accept="image/*" style="padding:6px">
            <small style="color:var(--color-gray);font-size:var(--fs-smaller)">
                Recommended: 1400 × 642 px. Max 5 MB.
                <?= $isEdit && $values['image_path'] ? 'Leave blank to keep current image.' : '' ?>
            </small>

            <?php if ($values['image_path']): ?>
            <div class="mt-2">
                <span style="font-size:var(--fs-smaller);color:var(--color-gray)">Current image:</span><br>
                <img src="<?= e(BASE_URL . $values['image_path']) ?>"
                     id="image-preview"
                     alt="current slide image"
                     style="max-width:320px;max-height:160px;object-fit:cover;
                            border-radius:var(--br-5);border:1px solid var(--color-gray-lighter);
                            margin-top:6px"
                     onerror="this.style.display='none'">
            </div>
            <?php else: ?>
            <img id="image-preview" src="" alt="preview" class="d-none mt-2"
                 style="max-width:320px;max-height:160px;object-fit:cover;
                        border-radius:var(--br-5);border:1px solid var(--color-gray-lighter)">
            <?php endif; ?>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="dl-btn dl-btn--primary">
                <?= $isEdit ? 'Save Changes' : 'Create Slide' ?>
            </button>
            <a href="<?= BASE_URL ?>admin/slides-list.php" class="dl-btn dl-btn--outline dl-btn--secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include ROOT_PATH . 'admin/partials/layout_end.php'; ?>
