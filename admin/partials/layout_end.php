        </main><!-- /.dl-admin-main -->
    </div><!-- /.flex-grow-1 -->
</div><!-- /.d-flex -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmQIiinMHaAnmFaH3tJXVXoGzFml" crossorigin="anonymous"></script>

<?php if (!empty($extraJs)): foreach ($extraJs as $src): ?>
<script src="<?= e($src) ?>"></script>
<?php endforeach; endif; ?>

<script>
$(function () {
    'use strict';

    /* Confirm-before-submit on delete forms */
    $('[data-confirm]').on('click', function (e) {
        if (!confirm($(this).data('confirm') || 'Are you sure?')) {
            e.preventDefault();
        }
    });

    /* Live image preview when file input changes */
    $('#image-upload').on('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#image-preview')
                    .attr('src', ev.target.result)
                    .removeClass('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    /* Auto-dismiss flash alerts after 4 s */
    setTimeout(function () {
        $('.dl-alert').fadeOut(400, function () { $(this).remove(); });
    }, 4000);
});
</script>
</body>
</html>
