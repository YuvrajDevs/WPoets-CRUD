<?php
/**
 * admin/slides-delete.php
 * POST-only handler — deletes a slide and its uploaded image file.
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Slide.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'admin/slides-list.php');
}

verifyCsrf();

$id    = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$slide = $id > 0 ? Slide::find($id) : null;

if (!$slide) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Slide not found.'];
    redirect(BASE_URL . 'admin/slides-list.php');
}

// Delete the physical image file from uploads/ (best-effort)
if (!empty($slide['image_path'])) {
    $fullPath = ROOT_PATH . $slide['image_path'];
    // Only delete files inside the uploads/ directory (security guard)
    $realPath = realpath($fullPath);
    $uploadsDir = realpath(ROOT_PATH . 'uploads/');
    if ($realPath && $uploadsDir && str_starts_with($realPath, $uploadsDir)) {
        @unlink($realPath);
    }
}

Slide::delete($id);

$_SESSION['flash'] = [
    'type'    => 'success',
    'message' => 'Slide deleted successfully.',
];

// Return to the exact page they came from (preserving "All Tabs" or specific active filters)
$referer = $_SERVER['HTTP_REFERER'] ?? '';
if ($referer && str_contains($referer, 'slides-list.php')) {
    redirect($referer);
} else {
    redirect(BASE_URL . 'admin/slides-list.php');
}
