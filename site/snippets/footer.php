  </main>
  <?php snippet('components/footer') ?>
<?php foreach (array_merge($scripts ?? [], ['reveal']) as $script): ?>
  <script src="<?= wove_asset('/assets/js/' . $script . '.js') ?>" defer></script>
<?php endforeach ?>
</body>
</html>
