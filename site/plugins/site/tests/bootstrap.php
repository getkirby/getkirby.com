<?php

define('KIRBY_HELPER_VIDEO', false);

$base = dirname(__DIR__, 4);

require_once __DIR__ . '/../vendor/autoload.php';
require_once $base . '/vendor/autoload.php';

// boot the actual site, so that tests can rely on
// the page models, the core extensions and the options
new Kirby\Cms\App([
	'roots' => [
		'index'   => $base . '/public',
		'base'    => $base,
		'content' => $base . '/content',
		'site'    => $base . '/site',
	]
]);
