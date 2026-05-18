<?php
/**
 * partials/footer.php
 * Closing scripts + </body></html>.
 * Expects: $extraJs (optional array of extra script URLs).
 */
$extraJs = $extraJs ?? [];
?>

    <!-- jQuery (required by Bootstrap 5 plugins + custom scripts) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Bootstrap 5 Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmQIiinMHaAnmFaH3tJXVXoGzFml" crossorigin="anonymous"></script>

    <!-- Swiper 11 -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Project scripts -->
    <script src="<?= ASSET_PATH ?>js/main.js"></script>

    <?php foreach ($extraJs as $src): ?>
    <script src="<?= e($src) ?>"></script>
    <?php endforeach; ?>

</body>
</html>
