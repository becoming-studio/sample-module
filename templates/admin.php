<?php
/**
 * Admin, Prompt builder: the template (a long text) and the latest entries.
 * The form posts to the module's admin route, which saves through the operation example_prompts_set.
 * @var array{template:string,entries:int} $data @var list<array> $entries
 */
use App\Form as F;
?>
<div class="greeting">
  <h1 class="display display-lg"><?= e(t('Prompt builder')) ?></h1>
  <p class="lead"><?= e(t('Members enter a topic and get a finished prompt to copy. You write the template.')) ?></p>
</div>
<form method="post" action="/admin/example-prompts" class="form-card">
  <?= App\Csrf::field() ?>
  <div class="form-section"><h2><?= e(t('Template')) ?></h2>
    <div class="form-grid">
      <?= F::textarea('template', t('Prompt template'), (string) ($data['template'] ?? ''), false, 8, t('{topic} stands for what the member enters.'), '', true) ?>
    </div>
  </div>
  <div class="form-actions"><button class="btn" data-variant="brand"><?= e(t('Save')) ?></button></div>
</form>
<div class="block-head"><h2><?= e(t('Latest topics')) ?></h2></div>
<?php if (!$entries): ?><p class="empty"><?= e(t('No topics yet.')) ?></p><?php else: ?>
<table class="data-table">
  <thead><tr><th><?= e(t('Topic')) ?></th><th><?= e(t('Member')) ?></th><th><?= e(t('Date')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($entries as $entry): ?>
    <tr><td><?= e((string) $entry['topic']) ?></td><td><a href="/admin/members/<?= (int) $entry['member_id'] ?>"><?= (int) $entry['member_id'] ?></a></td>
      <td><?= e(substr((string) $entry['created_at'], 0, 10)) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
