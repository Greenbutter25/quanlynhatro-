<?php
// includes/footer.php
?>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3"></div>

<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.php"></script>
<?php if (isset($extraJs)): ?>
    <?php foreach ($extraJs as $js): ?>
        <script src="<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
