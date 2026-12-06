<?php

return function (ArchivePage $page) {
	return [
		'versions' => array_filter(
			array_reverse($page->kirbyVersions()),
			fn ($item) => $item['hasDocs'] ?? null === true
		)
	];
};
