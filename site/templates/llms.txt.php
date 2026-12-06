<?php
/**
 * @var Kirby\Cms\Site $site
 * @var Kirby\Cms\Pages $docs
 */

$major    = (int)Kirby::version();
$previous = page('docs/archive')->kirbyVersions()[$major - 1] ?? null;
?>
# <?= $site->title() ?> Docs

> The official Kirby CMS documentation for Kirby <?= $major ?>, covering Guides, Reference, Cookbook and Quicktips.
<?php if ($previous): ?>

The docs for Kirby <?= $major - 1 ?> are archived at <?= $previous['link'] ?>.
<?php endif ?>

<?php snippet('templates/llms/guide', ['docs' => $docs->find('guide')]) ?>
****

<?php snippet('templates/llms/reference', ['docs' => $docs->find('reference')]) ?>
****

<?php snippet('templates/llms/cookbook', ['docs' => $docs->find('cookbook')]) ?>
****

<?php snippet('templates/llms/quicktips', ['docs' => $docs->find('quicktips')]) ?>
****

<?php snippet('templates/llms/glossary', ['docs' => $docs->find('glossary')]) ?>
