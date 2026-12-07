<?php

return function (ArchivePage $page) {
	return [
		'versions' => array_reverse($page->kirbyVersions())
	];
};
