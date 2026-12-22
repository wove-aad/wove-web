<?php
/**
 * Component preview. Every component with sample content, to check the build
 * against Figma at 390, 768, 1024 and 1440. Signed-in or local only (see the route in config.php).
 */
snippet('header', ['current' => 'work']);
$s = fn ($name) => '<h2 class="preview__name" id="' . $name . '">' . $name . '</h2>';
$fact = 'Wove worked with the Feirm People Co-op to build a site that farmers and members could run themselves.';
$quote = 'Wove listened. The site they built is one our members actually use, and one we can run ourselves.';
?>
<div class="preview">
  <?php snippet('components/page-header', [
    'kicker' => 'Components',
    'statement' => 'Every part of the site, in one place.',
    'news' => ['label' => 'Latest', 'date' => 'Dec 2026', 'title' => 'Wove joins the Public Service Hackathon', 'body' => 'A two-day build with service designers and public sector teams.', 'url' => '#'],
  ]) ?>

  <section class="section wrapper stack"><?= $s('Button, text link, tag') ?>
    <div class="cluster">
      <?php snippet('components/button', ['label' => 'Talk to us', 'url' => '#', 'arrow' => true]) ?>
      <?php snippet('components/button', ['label' => 'See all work', 'url' => '#', 'variant' => 'outline']) ?>
      <?php snippet('components/button', ['label' => 'Disabled', 'disabled' => true]) ?>
      <?php snippet('components/text-link', ['label' => 'All projects', 'url' => '#']) ?>
    </div>
    <div class="cluster">
      <?php foreach (['labs', 'strategy', 'brand', 'digital'] as $sv) snippet('components/tag', ['service' => $sv]) ?>
      <?php snippet('components/tag', ['label' => 'Plain tag']) ?>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Impact area link, filter, author, stat') ?>
    <div class="cluster">
      <?php snippet('components/impact-area-link', ['label' => 'Public services', 'url' => '#']) ?>
      <?php snippet('components/impact-area-link', ['label' => 'Circular economy', 'url' => '#', 'selected' => true]) ?>
      <?php snippet('components/filter', ['label' => 'All services', 'options' => [['label' => 'Labs', 'url' => '?service=labs'], ['label' => 'Strategy', 'url' => '?service=strategy']]]) ?>
      <?php snippet('components/filter', ['options' => [['label' => 'Digital', 'url' => '#', 'selected' => true]], 'clearUrl' => '#']) ?>
    </div>
    <?php snippet('components/author', ['name' => 'Grace McGinn', 'meta' => '4 min read']) ?>
    <div class="grid grid--3">
      <?php snippet('components/stat', ['figure' => '62%', 'label' => 'more members renewing online']) ?>
      <?php snippet('components/stat', ['figure' => '3×', 'label' => 'faster to publish a notice']) ?>
      <?php snippet('components/stat', ['figure' => '0.2g', 'label' => 'CO2 per page view']) ?>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Section header, split text') ?>
    <?php snippet('components/section-header', ['label' => 'Our work', 'heading' => 'Work that makes public life a little better.', 'link' => ['label' => 'All projects', 'url' => '#']]) ?>
    <?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Related projects', 'link' => ['label' => 'See all', 'url' => '#']]) ?>
    <?php snippet('components/split-text', ['label' => 'The brief', 'text' => '<p>' . html($fact) . '</p><p>' . html($fact) . '</p>']) ?>
  </section>

  <section class="section wrapper stack"><?= $s('Project card (A, three across; large, two columns)') ?>
    <div class="grid grid--3">
      <?php for ($i = 0; $i < 3; $i++) snippet('components/project-card', ['url' => '#', 'title' => 'A members’ site run by the co-op', 'client' => 'Feirm People Co-op', 'meta' => 'Digital · 2026', 'service' => 'digital']) ?>
    </div>
    <div class="grid grid--2">
      <?php for ($i = 0; $i < 2; $i++) snippet('components/project-card', ['url' => '#', 'title' => 'A campaign for the circular economy', 'client' => 'Circular', 'meta' => 'Brand · 2026', 'size' => 'large']) ?>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Wove Mind cards (A, F, G) and list rows (E)') ?>
    <div class="grid grid--3">
      <?php snippet('components/post-card', ['url' => '#', 'title' => 'After the ad: what public campaigns owe people', 'service' => 'brand', 'author' => 'Phoebe Webb', 'authorMeta' => '5 min read']) ?>
      <?php snippet('components/post-card', ['url' => '#', 'title' => 'Should AI have a god?', 'series' => 'Agents and ethics', 'seriesColour' => 'lilac', 'image' => null, 'style' => 'F']) ?>
      <?php snippet('components/post-card', ['url' => '#', 'title' => 'Do agents die?', 'series' => 'Agents and ethics', 'seriesColour' => 'coral']) ?>
    </div>
    <div>
      <?php snippet('components/post-card', ['style' => 'E', 'url' => '#', 'title' => 'Low-carbon sites without the trade-offs', 'service' => 'digital', 'author' => 'Karl Toomey', 'authorMeta' => '6 min read']) ?>
      <?php snippet('components/post-card', ['style' => 'E', 'url' => '#', 'title' => 'What a futures workshop is for', 'service' => 'labs', 'author' => 'Grace McGinn', 'authorMeta' => '4 min read']) ?>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Where next, service, right now cards') ?>
    <div class="grid grid--3">
      <?php snippet('components/where-next-card', ['url' => '#', 'title' => 'Our approach', 'body' => 'How we work with you, from first call to launch.']) ?>
      <?php snippet('components/service-card', ['url' => '#', 'title' => 'Strategy', 'body' => 'Organisation strategy and service design.']) ?>
      <?php snippet('components/right-now-card', ['service' => 'labs', 'title' => 'Running a futures day with the Arts Council']) ?>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Person card, service photo card, project list item') ?>
    <div class="grid grid--3">
      <?php snippet('components/person-card', ['url' => '#', 'name' => 'Fergal Adams', 'role' => 'UI designer']) ?>
      <?php snippet('components/service-photo-card', ['url' => '#', 'name' => 'Digital', 'service' => 'digital', 'body' => 'Products and platforms on open source stacks.']) ?>
      <div>
        <?php snippet('components/project-list-item', ['url' => '#', 'service' => 'digital', 'title' => 'Feirm People Co-op']) ?>
        <?php snippet('components/project-list-item', ['url' => '#', 'service' => 'brand', 'title' => 'Circular', 'active' => false]) ?>
      </div>
    </div>
  </section>

  <section class="section wrapper stack"><?= $s('Tab list') ?>
    <?php snippet('components/tab-list', ['id' => 'how', 'items' => [
      ['label' => 'Discovery', 'title' => 'We start by listening', 'body' => $fact],
      ['label' => 'Design', 'title' => 'We design in the open', 'body' => $fact],
      ['label' => 'Build', 'title' => 'We build in sprints', 'body' => $fact],
      ['label' => 'Care', 'title' => 'We look after it', 'body' => $fact],
    ]]) ?>
  </section>

  <section class="section wrapper stack area-circular-economy"><?= $s('Testimonial (card, in an impact area)') ?>
    <?php snippet('components/testimonial', ['items' => [
      ['quote' => $quote, 'name' => 'Member, Feirm People Co-op', 'client' => 'Feirm People Co-op'],
      ['quote' => 'Clear, calm and quick. They made a hard project feel simple.', 'name' => 'Director, Circular', 'client' => 'Circular'],
    ]]) ?>
  </section>

  <section class="area-public-services">
    <?php snippet('components/testimonial', ['background' => 'section', 'items' => [['quote' => $quote, 'name' => 'Member, Feirm People Co-op']]]) ?>
  </section>

  <section class="section wrapper stack"><?= $s('Contact block, email field') ?>
    <?php snippet('components/contact-block', ['name' => 'Grace McGinn, Director']) ?>
    <?php snippet('components/email-field', ['id' => 'preview-email', 'error' => 'Enter an email address like name@example.com']) ?>
  </section>
</div>
<?php snippet('footer', ['scripts' => ['testimonial', 'tab-list']]) ?>
