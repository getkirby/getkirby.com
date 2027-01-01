<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Http\Remote;
use Kirby\Toolkit\Str;

return function () {
	$pages    = new Pages();
	$response = Remote::get('https://plugins.getkirby.com/plugins.json');
	$plugins  = $response->json() ?? [];

	// never return an empty list on failure: the search index
	// gets fully replaced and would lose all plugins unnoticed
	if ($response->code() !== 200 || $plugins === []) {
		throw new Exception(
			'The plugins could not be loaded from plugins.getkirby.com (HTTP status ' . $response->code() . ')'
		);
	}

	foreach ($plugins as $plugin) {
		$slug = 'plugins/' . Str::after($plugin['url'], 'https://plugins.getkirby.com/');

		$pages->append(
			Page::factory([
				'slug'     => $slug,
				'template' => 'plugin',
				'model'    => 'plugin',
				'url'      => $plugin['url'],
				'content'  => [
					'title'       => $plugin['title'],
					'description' => $plugin['description'],
					'keywords'    => implode(', ', $plugin['topics'] ?? []),
					'text'        => $plugin['text'] ?? '',
				]
			])
		);
	}

	return $pages;
};
