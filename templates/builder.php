<?php
/**
 * /prompt-builder: the member enters a topic and gets the prompt to copy.
 * Templates use only the classes of the design package; e() escapes every value, t() translates every string.
 * @var array $member @var string $topic @var string $error @var string $prompt @var list<array> $entries
 */
?>
<div class="greeting">
  <h1 class="display display-lg"><?= e(t('Prompt builder')) ?></h1>
  <p class="lead"><?= e(t('Enter a topic. You get a finished prompt for your AI assistant.')) ?></p>
</div>
<?php if ($error !== ''): ?><div class="alert" data-variant="destructive" role="alert"><h2><?= e($error) ?></h2></div><?php endif; ?>
<form class="form-section" method="post" action="/prompt-builder">
  <?= App\Csrf::field() ?>
  <div class="form-grid">
    <?= App\Form::input('topic', t('Topic'), $topic, ['required' => '', 'maxlength' => '120'], true) ?>
  </div>
  <div class="form-actions"><button class="btn" data-variant="brand"><?= e(t('Build the prompt')) ?></button></div>
</form>
<?php if ($prompt !== ''): ?>
<?php // The copy block of the design package: the button copies the text of the <pre> (dist/prompt.js). ?>
<div class="prompt"><button class="btn" data-variant="outline" data-size="sm" type="button" data-copy data-copied="<?= e(t('Copied')) ?>"><?= e(t('Copy')) ?></button><pre><?= e($prompt) ?></pre></div>
<script src="<?= e(App\View::asset('/design/dist/prompt.js')) ?>" defer></script>
<?php endif; ?>
<?php if ($entries): ?>
<div class="block-head"><h2 class="display display-sm"><?= e(t('Your topics')) ?></h2></div>
<table class="data-table">
  <tbody>
  <?php foreach ($entries as $entry): ?>
    <tr><td><?= e($entry['topic']) ?></td>
      <td class="actions"><form method="post" action="/prompt-builder/<?= (int) $entry['id'] ?>/delete"><?= App\Csrf::field() ?><button class="btn" data-variant="ghost" data-size="sm"><?= e(t('Delete')) ?></button></form></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
