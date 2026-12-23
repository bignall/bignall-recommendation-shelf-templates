<?php
/**
 * A layout: a design for the item page, the list page and store pages, built two ways: as Etch blocks with
 * Etch styles, and as core blocks for any block theme (styled by assets/block-layouts.css).
 *
 * @package BignallRSTemplates
 */

declare(strict_types=1);

namespace BignallRSTemplates\Layouts;

use BignallRSTemplates\Etch\Node;

abstract class Layout {

	abstract public function id(): string;

	abstract public function label(): string;

	abstract public function description(): string;

	/**
	 * This layout's own styles: selector => CSS (Etch's nested CSS syntax).
	 *
	 * @return array<string, string>
	 */
	abstract protected function ownStyles(): array;

	/**
	 * The item page, inside <main>.
	 *
	 * @return list<Node>
	 */
	abstract public function single(): array;

	/**
	 * The list page and category pages, inside <main>.
	 *
	 * @return list<Node>
	 */
	abstract public function archive(): array;

	/**
	 * A store's page, inside <main>: its description, link and review, then the items it has.
	 *
	 * @return list<Node>
	 */
	abstract public function store(): array;

	/** The item page for block themes: full template markup in core blocks. */
	abstract public function blockSingle(): string;

	/** The list page and category pages for block themes: full template markup in core blocks. */
	abstract public function blockArchive(): string;

	/** A store's page for block themes: full template markup in core blocks. */
	abstract public function blockStore(): string;

	/**
	 * All styles the layout needs, shared tokens first.
	 *
	 * @return array<string, string>
	 */
	public function styles(): array {
		return array_merge( Tokens::styles(), $this->ownStyles() );
	}
}
