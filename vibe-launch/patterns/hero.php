<?php
/**
 * Title: Hero prompt
 * Slug: vibe-launch/hero
 * Categories: banner, featured
 * Keywords: hero, prompt, cta, ai, agent
 * Block Types: core/post-content
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"align":"center","className":"vl-eyebrow","style":{"typography":{"fontSize":"0.75rem","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}},"textColor":"muted"} -->
<p class="has-text-align-center vl-eyebrow has-muted-color has-text-color" style="font-size:0.75rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase">● &nbsp;WordPress · AI builder</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<h1 class="wp-block-heading has-text-align-center" style="margin-top:var(--wp--preset--spacing--20)">Build your WordPress site<br>by just describing it.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"typography":{"fontSize":"1.0625rem","lineHeight":"1.55"}},"textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);font-size:1.0625rem;line-height:1.55">Type what you want, pick your agent, and start building. Your prompt opens in a desktop AI agent — pre-loaded with the official <a href="https://github.com/Automattic/wp-skill">WordPress skill</a> as its build guide.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="vl-prompt" data-hero-prompt>
	<div class="vl-prompt__bar">
		<span class="vl-pill"><span class="vl-pill__dot"></span> New build</span>
		<span class="vl-prompt__hint">· what do you want to ship?</span>
	</div>

	<textarea class="vl-prompt__input" data-prompt-input rows="3" spellcheck="false" aria-label="Describe what you want to build">A recipe blog with a homepage, a filterable recipes archive, and a newsletter signup form</textarea>

	<div class="vl-prompt__suggest">
		<span class="vl-suggest__label">Start with</span>
		<button type="button" class="vl-chip" data-prompt-text="A recipe blog with a homepage, a filterable recipes archive, and a newsletter signup form" aria-pressed="true">Recipe blog</button>
		<button type="button" class="vl-chip" data-prompt-text="A photography portfolio with a masonry gallery, an about page, and a contact form" aria-pressed="false">Portfolio</button>
		<button type="button" class="vl-chip" data-prompt-text="A landing page for my bakery with the menu, opening hours, and a map" aria-pressed="false">Local business</button>
		<button type="button" class="vl-chip" data-prompt-text="A members area where visitors log in to see gated tutorials and track their progress" aria-pressed="false">Membership</button>
		<button type="button" class="vl-chip" data-prompt-text="An event site with a schedule, speaker bios, and an RSVP form" aria-pressed="false">Event site</button>
	</div>

	<div class="vl-prompt__foot">
		<div class="vl-tools">
			<span class="vl-tools__label" id="vl-build-label">Build in</span>
			<div class="vl-select" data-select>
				<button type="button" class="vl-select__trigger" data-select-trigger aria-haspopup="listbox" aria-expanded="false" aria-labelledby="vl-build-label">
					<span class="vl-select__current" data-select-current>
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g fill="currentColor"><rect x="11" y="2" width="2" height="20" rx="1"/><rect x="2" y="11" width="20" height="2" rx="1"/><rect x="11" y="2" width="2" height="20" rx="1" transform="rotate(45 12 12)"/><rect x="11" y="2" width="2" height="20" rx="1" transform="rotate(-45 12 12)"/></g></svg>
						<span class="vl-tool__name">Claude</span>
					</span>
					<svg class="vl-select__chev" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<ul class="vl-select__menu" data-select-menu role="listbox" aria-label="Choose an AI agent" hidden>
					<li class="vl-select__option is-active" data-tool="Claude" role="option" aria-selected="true" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g fill="currentColor"><rect x="11" y="2" width="2" height="20" rx="1"/><rect x="2" y="11" width="20" height="2" rx="1"/><rect x="11" y="2" width="2" height="20" rx="1" transform="rotate(45 12 12)"/><rect x="11" y="2" width="2" height="20" rx="1" transform="rotate(-45 12 12)"/></g></svg>
						<span class="vl-tool__name">Claude</span>
					</li>
					<li class="vl-select__option" data-tool="ChatGPT" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M4 5h16v11H9l-4 4z"/></svg>
						<span class="vl-tool__name">ChatGPT</span>
					</li>
					<li class="vl-select__option" data-tool="Cursor" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M5 3l14 8-6 1.5L9 19z"/></svg>
						<span class="vl-tool__name">Cursor</span>
					</li>
					<li class="vl-select__option" data-tool="Codex" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 8l-4 4 4 4m6-8l4 4-4 4"/></svg>
						<span class="vl-tool__name">Codex</span>
					</li>
				</ul>
			</div>
		</div>

		<button type="button" class="vl-cta" data-cta data-fallback-href="https://claude.ai/new">
			Start building in <span data-cta-tool>Claude</span> <span class="vl-cta__arrow" aria-hidden="true">→</span>
		</button>
	</div>

	<p class="vl-prompt__status" data-prompt-status role="status" aria-live="polite"></p>
</div>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"600"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-size:0.75rem;font-weight:600;letter-spacing:0.06em;text-transform:uppercase">Opens in</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-size:0.8125rem">Claude · ChatGPT · Cursor · Codex</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
