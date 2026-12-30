<?php
?>

<footer class="app-footer">

    <div class="footer-left">
        <p>
            &copy;
            <?= date('Y') ?>
            <?= e(APP_NAME) ?>.
            All Rights Reserved.
        </p>
    </div>

    <div class="footer-right">
        <span>Version
            <?= e(APP_VERSION) ?>
        </span>
        <span class="footer-status">
            <span class="status-dot"></span>
            System Online
        </span>
    </div>

</footer>

</div>

<script src="<?= e(url('assets/js/app.js')) ?>"></script>
<script src="<?= e(url('assets/js/validation.js')) ?>"></script>

</body>

</html>