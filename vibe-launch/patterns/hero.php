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
<p class="has-text-align-center has-muted-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);font-size:1.0625rem;line-height:1.55">Type what you want and pick your agent. We copy your prompt — wrapped with the official <a href="https://github.com/Automattic/wp-skill">WordPress skill</a> as its build guide — so you can paste it straight into your AI tool. What do you want to ship?</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="vl-prompt-wrap" data-hero-prompt>
<?php
$vl_wapuus = function_exists( 'vibe_launch_wapuus' ) ? vibe_launch_wapuus() : array();
shuffle( $vl_wapuus );
$vl_initial = array_slice( $vl_wapuus, 0, 4 );
?>
<div class="vl-wapuus" aria-hidden="true">
<?php foreach ( $vl_initial as $vl_src ) : ?>
<img class="vl-wapuu" data-wapuu src="<?php echo esc_url( $vl_src ); ?>" alt="" decoding="async">
<?php endforeach; ?>
</div>
<div class="vl-prompt">
	<textarea class="vl-prompt__input" data-prompt-input rows="3" spellcheck="false" aria-label="What do you want to ship?">A recipe blog with a homepage, a filterable recipes archive, and a newsletter signup form</textarea>

	<div class="vl-prompt__foot">
		<div class="vl-tools">
			<span class="vl-tools__label" id="vl-build-label">Build in</span>
			<div class="vl-select" data-select>
				<button type="button" class="vl-select__trigger" data-select-trigger aria-haspopup="listbox" aria-expanded="false" aria-labelledby="vl-build-label">
					<span class="vl-select__current" data-select-current>
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path clip-rule="evenodd" d="M20.998 10.949H24v3.102h-3v3.028h-1.487V20H18v-2.921h-1.487V20H15v-2.921H9V20H7.488v-2.921H6V20H4.487v-2.921H3V14.05H0V10.95h3V5h17.998v5.949zM6 10.949h1.488V8.102H6v2.847zm10.51 0H18V8.102h-1.49v2.847z"></path></svg>
						<span class="vl-tool__name">Claude Code</span>
					</span>
					<svg class="vl-select__chev" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<ul class="vl-select__menu" data-select-menu role="listbox" aria-label="Choose an AI agent" hidden>
					<li class="vl-select__option is-active" data-tool="Claude Code" role="option" aria-selected="true" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path clip-rule="evenodd" d="M20.998 10.949H24v3.102h-3v3.028h-1.487V20H18v-2.921h-1.487V20H15v-2.921H9V20H7.488v-2.921H6V20H4.487v-2.921H3V14.05H0V10.95h3V5h17.998v5.949zM6 10.949h1.488V8.102H6v2.847zm10.51 0H18V8.102h-1.49v2.847z"></path></svg>
						<span class="vl-tool__name">Claude Code</span>
					</li>
					<li class="vl-select__option" data-tool="WordPress Studio" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="-2 -2 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M20 10c0-5.51-4.49-10-10-10C4.48 0 0 4.49 0 10c0 5.52 4.48 10 10 10 5.51 0 10-4.48 10-10zM7.78 15.37L4.37 6.22c.55-.02 1.17-.08 1.17-.08.5-.06.44-1.13-.06-1.11 0 0-1.45.11-2.37.11-.18 0-.37 0-.58-.01C4.12 2.69 6.87 1.11 10 1.11c2.33 0 4.45.87 6.05 2.34-.68-.11-1.65.39-1.65 1.58 0 .74.45 1.36.9 2.1.35.61.55 1.36.55 2.46 0 1.49-1.4 5-1.4 5l-3.03-8.37c.54-.02.82-.17.82-.17.5-.05.44-1.25-.06-1.22 0 0-1.44.12-2.38.12-.87 0-2.33-.12-2.33-.12-.5-.03-.56 1.2-.06 1.22l.92.08 1.26 3.41zM17.41 10c.24-.64.74-1.87.43-4.25.7 1.29 1.05 2.71 1.05 4.25 0 3.29-1.73 6.24-4.4 7.78.97-2.59 1.94-5.2 2.92-7.78zM6.1 18.09C3.12 16.65 1.11 13.53 1.11 10c0-1.3.23-2.48.72-3.59C3.25 10.3 4.67 14.2 6.1 18.09zm4.03-6.63l2.58 6.98c-.86.29-1.76.45-2.71.45-.79 0-1.57-.11-2.29-.33.81-2.38 1.62-4.74 2.42-7.1z"></path></svg>
						<span class="vl-tool__name">WordPress Studio</span>
					</li>
					<li class="vl-select__option" data-tool="Codex" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path clip-rule="evenodd" d="M8.086.457a6.105 6.105 0 013.046-.415c1.333.153 2.521.72 3.564 1.7a.117.117 0 00.107.029c1.408-.346 2.762-.224 4.061.366l.063.03.154.076c1.357.703 2.33 1.77 2.918 3.198.278.679.418 1.388.421 2.126a5.655 5.655 0 01-.18 1.631.167.167 0 00.04.155 5.982 5.982 0 011.578 2.891c.385 1.901-.01 3.615-1.183 5.14l-.182.22a6.063 6.063 0 01-2.934 1.851.162.162 0 00-.108.102c-.255.736-.511 1.364-.987 1.992-1.199 1.582-2.962 2.462-4.948 2.451-1.583-.008-2.986-.587-4.21-1.736a.145.145 0 00-.14-.032c-.518.167-1.04.191-1.604.185a5.924 5.924 0 01-2.595-.622 6.058 6.058 0 01-2.146-1.781c-.203-.269-.404-.522-.551-.821a7.74 7.74 0 01-.495-1.283 6.11 6.11 0 01-.017-3.064.166.166 0 00.008-.074.115.115 0 00-.037-.064 5.958 5.958 0 01-1.38-2.202 5.196 5.196 0 01-.333-1.589 6.915 6.915 0 01.188-2.132c.45-1.484 1.309-2.648 2.577-3.493.282-.188.55-.334.802-.438.286-.12.573-.22.861-.304a.129.129 0 00.087-.087A6.016 6.016 0 015.635 2.31C6.315 1.464 7.132.846 8.086.457zm-.804 7.85a.848.848 0 00-1.473.842l1.694 2.965-1.688 2.848a.849.849 0 001.46.864l1.94-3.272a.849.849 0 00.007-.854l-1.94-3.393zm5.446 6.24a.849.849 0 000 1.695h4.848a.849.849 0 000-1.696h-4.848z"></path></svg>
						<span class="vl-tool__name">Codex</span>
					</li>
					<li class="vl-select__option" data-tool="Cursor" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path d="M22.106 5.68L12.5.135a.998.998 0 00-.998 0L1.893 5.68a.84.84 0 00-.419.726v11.186c0 .3.16.577.42.727l9.607 5.547a.999.999 0 00.998 0l9.608-5.547a.84.84 0 00.42-.727V6.407a.84.84 0 00-.42-.726zm-.603 1.176L12.228 22.92c-.063.108-.228.064-.228-.061V12.34a.59.59 0 00-.295-.51l-9.11-5.26c-.107-.062-.063-.228.062-.228h18.55c.264 0 .428.286.296.514z"></path></svg>
						<span class="vl-tool__name">Cursor</span>
					</li>
					<li class="vl-select__option" data-tool="Antigravity" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path d="M21.751 22.607c1.34 1.005 3.35.335 1.508-1.508C17.73 15.74 18.904 1 12.037 1 5.17 1 6.342 15.74.815 21.1c-2.01 2.009.167 2.511 1.507 1.506 5.192-3.517 4.857-9.714 9.715-9.714 4.857 0 4.522 6.197 9.714 9.715z"></path></svg>
						<span class="vl-tool__name">Antigravity</span>
					</li>
					<li class="vl-select__option" data-tool="Windsurf" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path clip-rule="evenodd" d="M23.78 5.004h-.228a2.187 2.187 0 00-2.18 2.196v4.912c0 .98-.804 1.775-1.76 1.775a1.818 1.818 0 01-1.472-.773L13.168 5.95a2.197 2.197 0 00-1.81-.95c-1.134 0-2.154.972-2.154 2.173v4.94c0 .98-.797 1.775-1.76 1.775-.57 0-1.136-.289-1.472-.773L.408 5.098C.282 4.918 0 5.007 0 5.228v4.284c0 .216.066.426.188.604l5.475 7.889c.324.466.8.812 1.351.938 1.377.316 2.645-.754 2.645-2.117V11.89c0-.98.787-1.775 1.76-1.775h.002c.586 0 1.135.288 1.472.773l4.972 7.163a2.15 2.15 0 001.81.95c1.158 0 2.151-.973 2.151-2.173v-4.939c0-.98.787-1.775 1.76-1.775h.194c.122 0 .22-.1.22-.222V5.225a.221.221 0 00-.22-.222z"></path></svg>
						<span class="vl-tool__name">Windsurf</span>
					</li>
					<li class="vl-select__option" data-tool="Gemini CLI" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path d="M16.793 10.358v3.867L7.236 18.82v-2.8l7.751-3.728-7.75-3.728V5.763l9.556 4.595z"></path><path clip-rule="evenodd" d="M19.608 0A4.392 4.392 0 0124 4.392v15.216A4.392 4.392 0 0119.608 24H4.392A4.392 4.392 0 010 19.608V4.392A4.392 4.392 0 014.392 0h15.216zM4.26 1.444A2.816 2.816 0 001.444 4.26v15.48a2.816 2.816 0 002.816 2.816h15.48a2.816 2.816 0 002.816-2.816V4.26a2.816 2.816 0 00-2.816-2.816H4.26z"></path></svg>
						<span class="vl-tool__name">Gemini CLI</span>
					</li>
					<li class="vl-select__option" data-tool="Open Code" role="option" aria-selected="false" tabindex="-1">
						<svg class="vl-tool__mark" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true" focusable="false"><path d="M16 6H8v12h8V6zm4 16H4V2h16v20z"></path></svg>
						<span class="vl-tool__name">Open Code</span>
					</li>
				</ul>
			</div>
		</div>

		<button type="button" class="vl-cta" data-cta>
			Start building in <span data-cta-tool>Claude Code</span> <span class="vl-cta__arrow" aria-hidden="true">→</span>
		</button>
	</div>

	<p class="vl-prompt__status" data-prompt-status role="status" aria-live="polite"></p>

	<div class="vl-modal" data-modal hidden>
		<div class="vl-modal__backdrop" data-modal-close></div>
		<div class="vl-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="vl-modal-title" tabindex="-1">
			<button type="button" class="vl-modal__x" data-modal-close aria-label="Close">&times;</button>
			<p class="vl-modal__badge"><span class="vl-modal__check" aria-hidden="true"></span> Prompt copied to your clipboard</p>
			<h2 class="vl-modal__title" id="vl-modal-title">Open <span data-modal-app>Claude Code</span> and paste your prompt</h2>
			<p class="vl-modal__lede">Your full prompt — including the WordPress build guide — is on your clipboard. Then:</p>
			<ol class="vl-modal__steps" data-modal-steps></ol>
			<div class="vl-modal__foot">
				<button type="button" class="vl-modal__copy" data-modal-copy>Copy prompt again</button>
				<button type="button" class="vl-modal__done" data-modal-close>Got it</button>
			</div>
		</div>
	</div>
</div>

<div class="vl-prompt__suggest">
	<span class="vl-suggest__label">Start with</span>
	<button type="button" class="vl-chip" data-prompt-text="A recipe blog with a homepage, a filterable recipes archive, and a newsletter signup form" aria-pressed="true">Recipe blog</button>
	<button type="button" class="vl-chip" data-prompt-text="A photography portfolio with a masonry gallery, an about page, and a contact form" aria-pressed="false">Portfolio</button>
	<button type="button" class="vl-chip" data-prompt-text="A landing page for my bakery with the menu, opening hours, and a map" aria-pressed="false">Local business</button>
	<button type="button" class="vl-chip" data-prompt-text="A members area where visitors log in to see gated tutorials and track their progress" aria-pressed="false">Membership</button>
	<button type="button" class="vl-chip" data-prompt-text="An event site with a schedule, speaker bios, and an RSVP form" aria-pressed="false">Event site</button>
</div>
</div>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"600"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-size:0.75rem;font-weight:600;letter-spacing:0.06em;text-transform:uppercase">Works with</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8125rem"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-size:0.8125rem">Claude Code · WordPress Studio · Codex · Cursor · Antigravity · Windsurf · Gemini CLI · Open Code</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
