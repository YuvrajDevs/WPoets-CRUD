<?php
/**
 * admin/tabs-form.php
 * Create (GET) / Edit (GET ?id=N) / Process (POST) a Tab.
 * PRG pattern: POST → redirect on success.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// ── Determine mode ───────────────────────────────────────
$id       = isset($_GET['id'])  ? (int)$_GET['id']
          : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$isEdit   = $id > 0;
$existing = $isEdit ? Tab::find($id) : null;

if ($isEdit && !$existing) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Tab not found.'];
    redirect(BASE_URL . 'admin/tabs-list.php');
}

// Preset icon options (matches assets/icons/)
$presetIcons = [
    ''                           => '— None —',
    'assets/icons/learning.svg'      => 'Learning',
    'assets/icons/technology.svg'    => 'Technology',
    'assets/icons/communication.svg' => 'Communication',
    'assets/icons/default.svg'       => 'Default',
];

// ── Handle POST ──────────────────────────────────────────
$errors = [];
$values = [
    'title'      => $existing['title']      ?? '',
    'icon'       => $existing['icon']       ?? '',
    'sort_order' => $existing['sort_order'] ?? 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $values['title']      = trim($_POST['title']      ?? '');
    $values['icon']       = trim($_POST['icon']       ?? $values['icon']);
    $values['sort_order'] = (int)($_POST['sort_order'] ?? 0);

    // Icon: custom upload takes precedence over preset
    if (!empty($_FILES['icon_upload']['name'])) {
        try {
            $file = $_FILES['icon_upload'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Icon upload failed with error code ' . $file['error']);
            }
            if ($file['size'] > 512 * 1024) {
                throw new RuntimeException('Icon file must be smaller than 512 KB.');
            }

            // Secure MIME type detection via finfo
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            
            // Allow SVG with XML type or basic image types
            $allowed = [
                'image/svg+xml'   => 'svg',
                'image/svg'       => 'svg',
                'image/png'       => 'png',
                'image/jpeg'      => 'jpg',
                'image/webp'      => 'webp',
            ];

            if (!array_key_exists($mime, $allowed)) {
                throw new RuntimeException('Icon must be a valid SVG, PNG, JPEG, or WebP image.');
            }

            $ext = $allowed[$mime];
            $filename = 'icon_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $destDir  = ROOT_PATH . 'assets/icons/';
            
            if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
                throw new RuntimeException('Could not create assets/icons/ directory.');
            }

            if (!move_uploaded_file($file['tmp_name'], $destDir . $filename)) {
                throw new RuntimeException('Could not save icon file.');
            }

            $values['icon'] = 'assets/icons/' . $filename;
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    // Validate
    $validationErrors = Tab::validate($values);
    $errors = array_merge($errors, $validationErrors);

    if (empty($errors)) {
        $data = [
            'title'      => $values['title'],
            'icon'       => $values['icon'],
            'sort_order' => $values['sort_order'],
        ];

        if ($isEdit) {
            Tab::update($id, $data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tab updated successfully.'];
        } else {
            Tab::create($data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tab created successfully.'];
        }
        redirect(BASE_URL . 'admin/tabs-list.php');
    }
}

$pageTitle = $isEdit ? 'Edit Tab' : 'New Tab';
include ROOT_PATH . 'admin/partials/layout_start.php';
?>

<div class="dl-card" style="max-width:640px">
    <div class="dl-card__header">
        <h2 class="dl-card__title"><?= $isEdit ? 'Edit Tab' : 'Create Tab' ?></h2>
        <a href="<?= BASE_URL ?>admin/tabs-list.php" class="dl-btn dl-btn--sm dl-btn--outline dl-btn--secondary">← Back</a>
    </div>

    <!-- Validation errors -->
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
          action="<?= BASE_URL ?>admin/tabs-form.php"
          enctype="multipart/form-data"
          novalidate>
        <?= csrfField() ?>
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>

        <!-- Title -->
        <div class="dl-form-group">
            <label class="dl-label" for="f-title">Title <span style="color:var(--color-danger)">*</span></label>
            <input id="f-title" name="title" type="text" class="dl-input"
                   value="<?= e($values['title']) ?>"
                   maxlength="120" required
                   placeholder="e.g. Learning">
        </div>

        <!-- Sort Order -->
        <div class="dl-form-group">
            <label class="dl-label" for="f-order">Sort Order</label>
            <input id="f-order" name="sort_order" type="number" class="dl-input"
                   value="<?= (int)$values['sort_order'] ?>" min="0" max="999"
                   style="max-width:120px">
            <small style="color:var(--color-gray);font-size:var(--fs-smaller)">Lower = first in list.</small>
        </div>

        <!-- Icon — preset select -->
        <div class="dl-form-group">
            <label class="dl-label" for="f-icon">Icon — Preset</label>
            <select id="f-icon" name="icon" class="dl-select">
                <?php foreach ($presetIcons as $path => $label): ?>
                <option value="<?= e($path) ?>"
                    <?= $values['icon'] === $path ? 'selected' : '' ?>>
                    <?= e($label) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Icon — custom upload -->
        <div class="dl-form-group">
            <label class="dl-label" for="icon-upload">Icon — Custom Upload (SVG / PNG)</label>
            <input id="icon-upload" name="icon_upload" type="file"
                   class="dl-input" accept=".svg,.png,.jpg,.webp"
                   style="padding:6px">
            <small style="color:var(--color-gray);font-size:var(--fs-smaller)">
                Overrides preset selection. Max 512 KB.
            </small>
            <?php if ($isEdit && $values['icon']): ?>
            <div class="mt-2">
                <span style="font-size:var(--fs-smaller);color:var(--color-gray)">Current:</span>
                <img src="<?= e(BASE_URL . $values['icon']) ?>" alt="current icon"
                     id="image-preview"
                     style="width:48px;height:48px;object-fit:contain;display:inline-block;vertical-align:middle;margin-left:8px"
                     onerror="this.style.display='none'">
            </div>
            <?php else: ?>
            <img id="image-preview" src="" alt="preview" class="d-none mt-2"
                 style="width:48px;height:48px;object-fit:contain">
            <?php endif; ?>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="dl-btn dl-btn--primary">
                <?= $isEdit ? 'Save Changes' : 'Create Tab' ?>
            </button>
            <a href="<?= BASE_URL ?>admin/tabs-list.php" class="dl-btn dl-btn--outline dl-btn--secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include ROOT_PATH . 'admin/partials/layout_end.php'; ?>
