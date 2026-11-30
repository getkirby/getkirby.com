<?php

define('KIRBY_HELPER_VIDEO', false);

require dirname(__DIR__) . '/vendor/autoload.php';

$kirby = new Kirby([
	'roots' => [
		'index'    => __DIR__,
		'base'     => $base = dirname(__DIR__),
		'content'  => $base . '/content',
		'site'     => $base . '/site',
	]
]);

echo $kirby->render();
