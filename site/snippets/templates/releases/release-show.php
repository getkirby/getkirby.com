<?php
/**
 * @var ReleasePage $page
 */
?>
<?php if ($page->releaseShow()->isNotEmpty()): ?>
<section id="release-show" class="mb-42">
	<header class="max-w-xl mb-6">
		<h2 class="h2">Release show</h2>
		<p class="h2 color-gray-600"><?= widont('Watch us demo all the new features live') ?></p>
	</header>

	<figure class="rounded overflow-hidden shadow-2xl">
		<?= video(
			$page->releaseShow()->value(),
			$page->image('release-show.jpg'),
			['sizes' => '(min-width: 1440px) 1248px, (min-width: 1152px) calc(100vw - 192px), (min-width: 480px) calc(100vw - 96px), calc(100vw - 48px)'],
			['title' => $page->title() . ' release show']
		) ?>
	</figure>
</section>
<?php endif ?>
