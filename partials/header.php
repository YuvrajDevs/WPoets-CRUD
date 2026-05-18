<?php
/**
 * partials/header.php
 * Top navigation bar (minimal for this single-page design).
 */
?>
<header class="dl-header" role="banner">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="<?= BASE_URL ?>" class="dl-header__brand" aria-label="DelphianLogic Home">
            <span class="dl-header__brand-text">DelphianLogic</span>
        </a>
        <nav class="dl-header__nav" aria-label="Main navigation">
            <a href="<?= BASE_URL ?>admin/" class="dl-header__admin-link">Admin</a>
        </nav>
    </div>
</header>
