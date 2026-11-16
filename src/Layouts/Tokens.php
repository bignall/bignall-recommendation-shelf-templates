<?php
/**
 * Design tokens every layout uses, set on .wtb-layout (each top-level section carries it).
 *
 * Each token reads the site's Automatic.css variable when there is one and falls back to a
 * neutral value, so the layouts take on the site's brand with ACSS and still look finished
 * without it. Only ACSS variables that mean the same thing in ACSS 3 and 4 are used (not --base,
 * whose meaning changed). Change the look for the whole site by overriding --wtbt-* here.
 *
 * Containers get gap: 0 because some ACSS setups add a gap between everything in a section,
 * which would stack on top of the layouts' own spacing and differ from site to site.
 *
 * @package WhereToBuyTemplates
 */

declare(strict_types=1);

namespace WhereToBuyTemplates\Layouts;

final class Tokens {

	/** @return array<string, string> */
	public static function styles(): array {
		return array(
			'.wtb-layout' => <<<'CSS'
--wtbt-primary: var(--primary, #2f2a4a);
--wtbt-secondary: var(--secondary, #6b5f8a);
--wtbt-accent: var(--accent, #e8b23a);
--wtbt-accent-hover: var(--accent-hover, color-mix(in oklab, var(--wtbt-accent) 86%, black));
--wtbt-ink: var(--text-dark, #1f1d29);
--wtbt-muted: color-mix(in oklab, var(--wtbt-ink) 68%, transparent);
--wtbt-surface: var(--white, #ffffff);
--wtbt-on-primary: var(--white, #ffffff);
--wtbt-tint: color-mix(in oklab, var(--wtbt-primary) 7%, var(--wtbt-surface));
--wtbt-line: color-mix(in oklab, var(--wtbt-primary) 18%, transparent);
--wtbt-heading-font: var(--heading-font-family, inherit);
--wtbt-text-font: var(--text-font-family, inherit);
--wtbt-label-font: var(--font-mono, var(--wtbt-text-font));
--wtbt-space-s: var(--space-s, 1rem);
--wtbt-space-m: var(--space-m, 1.5rem);
--wtbt-space-l: var(--space-l, 2rem);
--wtbt-space-xl: var(--space-xl, 3rem);
--wtbt-space-xxl: var(--space-xxl, 4.5rem);
--wtbt-radius: 0.75rem;
--wtbt-width: var(--content-width, 72rem);
padding-block: var(--section-space-m, clamp(3rem, 2rem + 4vw, 6rem));
padding-inline: var(--gutter, clamp(1rem, 4vw, 3rem));
color: var(--wtbt-ink);
font-family: var(--wtbt-text-font);
& [data-etch-element="container"] { max-inline-size: var(--wtbt-width); gap: 0; }
CSS,
		);
	}
}
