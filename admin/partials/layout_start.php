<?php
/**
 * admin/partials/layout_start.php
 * Opens the admin HTML shell: <head>, sidebar, topbar, flash message.
 * Parent must set $pageTitle before including this.
 */
if (session_status() === PHP_SESSION_NONE) session_start();

// Disable browser caching for all admin actions (prevent stale lists after CRUD actions)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Pop one-time flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Active-nav helpers
$selfUri  = $_SERVER['PHP_SELF'] ?? '';
$isTabs   = str_contains($selfUri, 'tabs');
$isSlides = str_contains($selfUri, 'slides');
$isDash   = !$isTabs && !$isSlides;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> — <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Titillium+Web:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="<?= ASSET_PATH ?>css/variables.css">
    <link rel="stylesheet" href="<?= ASSET_PATH ?>css/components.css">
    <style>
        /* Admin-only micro overrides */
        body { background: var(--color-gray-white); }
        .dl-admin-sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        .dl-admin-main { padding: var(--gap-6); }
        /* Sidebar mobile toggle */
        @media (max-width: 767.98px) {
            .dl-admin-sidebar { display: none !important; }
            .dl-admin-main    { padding: var(--gap-4); }
        }
    </style>
</head>
<body class="dl-admin-body">

<div class="d-flex" style="min-height:100vh">

    <!-- ── Sidebar ── -->
    <aside class="dl-admin-sidebar d-none d-md-flex flex-column">
        <a href="<?= BASE_URL ?>" class="dl-admin-sidebar__brand">DelphianLogic</a>
        <nav class="dl-admin-sidebar__nav">
            <a href="<?= BASE_URL ?>admin/" <?= $isDash   ? 'class="active"' : '' ?>>Dashboard</a>
            <a href="<?= BASE_URL ?>admin/tabs-list.php"   <?= $isTabs   ? 'class="active"' : '' ?>>Tabs</a>
            <a href="<?= BASE_URL ?>admin/slides-list.php" <?= $isSlides ? 'class="active"' : '' ?>>Slides</a>
            <hr style="border-color:rgba(255,255,255,.12);margin:var(--gap-3) var(--gap-4) var(--gap-2)">
            <a href="<?= BASE_URL ?>" target="_blank" rel="noopener">← View Site</a>
        </nav>
    </aside>

    <!-- ── Main area ── -->
    <div class="flex-grow-1 d-flex flex-column">

        <!-- Top bar -->
        <div class="dl-admin-topbar">
            <span class="dl-admin-topbar__title"><?= e($pageTitle ?? 'Admin') ?></span>
            <a href="<?= BASE_URL ?>" target="_blank" rel="noopener"
               class="dl-btn dl-btn--sm dl-btn--secondary dl-btn--outline">View Site ↗</a>
        </div>

        <!-- Flash -->
        <?php if ($flash): ?>
        <div class="dl-alert dl-alert--<?= e($flash['type']) ?>"
             style="margin:var(--gap-4) var(--gap-6) 0" role="alert">
            <?= e($flash['message']) ?>
        </div>
        <?php endif; ?>

        <!-- Page content starts here (closed in layout_end.php) -->
        <main class="dl-admin-main flex-grow-1">
