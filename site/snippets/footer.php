  </main>
  <?php snippet('components/footer') ?>
<?php foreach (array_unique(array_merge($scripts ?? [], ['reveal', 'testimonial'])) as $script): ?>
  <script src="<?= wove_asset('/assets/js/' . $script . '.js') ?>" defer></script>
<?php endforeach ?>
</body>
</html>
