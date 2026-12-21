<?php

class GlossaryEntryPage extends DefaultPage
{
	public function markdownUrl(): string
	{
		return parent::url() . '.md';
	}

	public function menuUrl(): string
	{
		// without a link of its own, an entry would redirect to itself,
		// so it points to its explanation on the glossary page instead
		return $this->link()->toUrl() ?? $this->parent()->url() . '#' . $this->slug();
	}
}
