<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<?php foreach (($extraScripts ?? []) as $s): ?><script src="<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
