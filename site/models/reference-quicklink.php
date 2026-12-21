<?php

use Kirby\Cms\Field;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;

class ReferenceQuickLinkPage extends Page
{
	/**
	 * Creates children collection from `menu` content field
	 */
	public function children(): Pages
	{
		return $this->children ??= Pages::factory(
			static::childrenFromContentField($this->menu()),
			$this
		);
	}

	/**
	 * Returns quicklinks children array for field values
	 */
	public static function childrenFromContentField(Field $field): array
	{
		$children = [];

		if ($field->isNotEmpty()) {
			foreach ($field->yaml() as $index => $menu) {
				$children[] = match ($menu) {
					// a random slug could match a sibling page
					// (e.g. `cms`) and replace it in the menu
					'--' => [
						'slug'     => '_separator-' . $index,
						'template' => 'separator',
						'num'      => 0
					],
					default => [
						'slug'     => basename($menu),
						'model'    => 'reference-quicklink',
						'template' => 'reference-quicklink',
						'num'      => 0,
						'content'  => ['link'  => 'docs/reference/' . $menu]
					]
				};
			}
		}

		return $children;
	}

	/**
	 * Returns whether the referenced page is open
	 */
	public function isOpen(): bool
	{
		return $this->link()->toPage()?->isOpen() ?? false;
	}

	public function template()
	{
		return $this->kirby()->template('link');
	}

	public function title(): Field
	{
		$title = $this->content()->get('title');

		if ($title->isNotEmpty()) {
			return $title;
		}

		$link = $this->link()->toPage();
		return new Field($this, 'title', $link ? $link->title() : null);
	}

}
