<?php
/**
 * partials/head.php
 * <head> section — shared by frontend and admin.
 * Expects: $pageTitle (optional), $extraCss (optional array of extra stylesheet URLs).
 */
$pageTitle = $pageTitle ?? APP_NAME;
$extraCss  = $extraCss  ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DelphianLogic – interactive service showcase with tabs, sliders and synced image panels.">
    <title><?= e($pageTitle) ?></title>

    <!-- Google Fonts: Titillium Web (headings) + Open Sans (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&family=Titillium+Web:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Swiper 11 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Project Design Tokens + Components -->
    <link rel="stylesheet" href="<?= ASSET_PATH ?>css/variables.css">
    <link rel="stylesheet" href="<?= ASSET_PATH ?>css/main.css">
    <link rel="stylesheet" href="<?= ASSET_PATH ?>css/components.css">

    <?php foreach ($extraCss as $href): ?>
    <link rel="stylesheet" href="<?= e($href) ?>">
    <?php endforeach; ?>

    <link rel="icon" type="image/svg+xml" href="<?= ASSET_PATH ?>images/favicon.svg">
</head>
<body>
