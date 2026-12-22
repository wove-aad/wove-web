  </main>
  <?php snippet('components/footer') ?>
<?php foreach ($scripts ?? [] as $script): ?>
  <script src="<?= wove_asset('/assets/js/' . $script . '.js') ?>" defer></script>
<?php endforeach ?>
</body>
</html>
