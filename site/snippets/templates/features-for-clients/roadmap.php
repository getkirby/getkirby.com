<?php

use Kirby\Toolkit\Str;

$milestones = [
	[
		'title' => 'beta',
		'date'  => new DateTimeImmutable('2011-01-01'),
		'month' => 'early',
	]
];

foreach (page('docs/archive')->kirbyVersions() as $version) {
	$milestones[] = [
		'title' => $version['mainVersion'] . '.0',
		'date'  => new DateTimeImmutable(Str::before($version['since'] . ' – ', ' – ')),
	];
}

// the width of each step reflects the years until the next release
foreach ($milestones as $index => $milestone) {
	$next = $milestones[$index + 1]['date'] ?? new DateTimeImmutable();
	$diff = $milestone['date']->diff($next);

	$milestones[$index]['grow'] = max(1, round($diff->y + $diff->m / 12, 1));
}

?>
<style>
.roadmap {
	position: relative;
}
.roadmap-version {
	font-size: var(--text-lg);
	line-height: 1.125;
}
.roadmap-month {
	display: none;
}
@media screen and (min-width: 40rem) {
	.roadmap-version {
		font-size: var(--text-3xl);
	}
}
@media screen and (min-width: 60rem) {
	.roadmap-month {
		display: inline;
	}
}
.roadmap::after,
.roadmap li::after {
	position: absolute;
	left: 1.5rem;
	right: 0;
	bottom: -.75rem;
	content: "";
	height: 2px;
	background: var(--color-black);
}
.roadmap li {
	position: relative;
}
.roadmap li::after {
	width: 2px;
	height: .75rem;
	right: auto;
}
.roadmap li:last-child::after {
	background: none;
	left: auto;
	right: 0;
	width: auto;
	height: auto;
	bottom: calc(-.75rem - 5px);
	border-top: 6px solid transparent;
	border-left: 6px solid var(--color-black);
	border-bottom: 6px solid transparent;
}
</style>

<section id="roadmap" class="mb-42">
	<?php snippet('templates/features/intro', [
		'title' => 'Long-term thinking',
		'intro' => 'Backed by a sustainable business',
		'text'  => 'We know how important it is that you can trust your content management system not to vanish the next day. That’s why we build our business on a sustainable model with a reliable roadmap. Kirby has been around and profitable for over a decade. We plan for the next decade.'
	]) ?>
	<ul class="roadmap flex justify-between mb-24">
		<?php foreach ($milestones as $milestone): ?>
		<li style="flex-grow: <?= $milestone['grow'] ?>">
			<p class="roadmap-version"><?= $milestone['title'] ?></p>
			<p class="font-mono text-xs">
				<span class="roadmap-month"><?= $milestone['month'] ?? $milestone['date']->format('F') ?></span>
				<?= $milestone['date']->format('Y') ?>
			</p>
		</li>
		<?php endforeach ?>
		<li></li>
	</ul>

	<ul class="columns rounded overflow-hidden" style="--columns: 3; --gap: var(--spacing-1)">
		<?php foreach ([
			[
				'title' => 'Future-proof',
				'text'  => 'Kirby helps you grow and maintain projects after launch. React to client requests and requirement changes immediately and efficiently. Never be afraid of unexpected road-blocks anymore.',
			],
			[
				'title' => 'No lock-in',
				'text'  => 'We want to keep you as customers for as long as possible. But we don’t want to lock you in. Kirby’s content structure is open and easy to migrate to any other system. This is all about giving you confidence in our system.',
			],
			[
				'title' => 'Professional support',
				'text'  => 'With dedicated support in (link: https://forum.getkirby.com/ text: our forum class: underline), a direct communication channel on (link: https://chat.getkirby.com text: our chat server class: underline) or via (email: support@getkirby.com text: email class: underline) and optional team workshops, we are here to help you and your team.',
			]
		] as $feature): ?>
		<li class="bg-light p-6">
			<?php snippet('templates/features/feature', ['feature' => $feature]) ?>
		</li>
		<?php endforeach ?>
	</ul>
</section>
