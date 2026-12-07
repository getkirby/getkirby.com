<?php

class ArchivePage extends DefaultPage
{
	public function kirbyVersions(): array
	{
		$versions = [];

		foreach (array_reverse($this->kirby()->page('security')->kirbyVersionsByMajor()) as $version) {
			$number = ltrim($version['shortName'], 'v');

			$since = date('M Y', strtotime($version['initialRelease']));
			if ($version['endOfActiveSupport'] !== null) {
				$since .= ' – ' . date('M Y', strtotime($version['endOfActiveSupport']));
			}

			$description = match ($version['status']) {
				'active-support'   => 'is the latest version of Kirby. <br><strong class="color-black">Start new projects with this version!</strong>',
				'security-support' => 'is not the most current version of Kirby and should not be used for new projects.',
				default            => 'has reached its end of life and is no longer supported by us.'
			};

			$versions[$number] = [
				'title'       => 'Kirby ' . $number,
				'hasDocs'     => true,
				'mainVersion' => $number,
				'since'       => $since,
				'description' => $description,
				'link'        => 'https://' . ($version['status'] !== 'active-support' ? 'v' . $number . '.' : '') . 'getkirby.com/docs',
				'repo'        => 'https://github.com/getkirby' . ($number === '1' || $number === '2' ? '-v' . $number : ''),
			];
		}

		return $versions;
	}
}
