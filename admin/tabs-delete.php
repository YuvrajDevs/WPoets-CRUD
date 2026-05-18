<?php
/**
 * admin/tabs-delete.php
 * POST-only handler — deletes a tab (cascades slides via FK).
 */
define('ROOT_PATH', dirname(__DIR__) . '/');
require_once ROOT_PATH . 'bootstrap.php';
require_once ROOT_PATH . 'classes/Tab.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'admin/tabs-list.php');
}

verifyCsrf();

$id  = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$tab = $id > 0 ? Tab::find($id) : null;

if (!$tab) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Tab not found.'];
    redirect(BASE_URL . 'admin/tabs-list.php');
}

Tab::delete($id);

$_SESSION['flash'] = [
    'type'    => 'success',
    'message' => 'Tab "' . $tab['title'] . '" and all its slides were deleted.',
];

redirect(BASE_URL . 'admin/tabs-list.php');
