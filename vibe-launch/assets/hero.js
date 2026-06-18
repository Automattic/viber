/* Vibe Launch — hero prompt deep-link.
 *
 * Clicking "Start building in <tool>" opens a desktop AI agent pre-loaded with:
 *   <the visitor's prompt>  +  an instruction to build it as a WordPress site,
 *   using the official WordPress skill (Automattic/wp-skill) as the build guide.
 *
 * The desktop app is opened via a custom URL scheme (claude://, chatgpt://)
 * when one is registered; otherwise we fall back to the web app. The full
 * prompt is also copied to the clipboard as a universal fallback.
 */
( function () {
	'use strict';

	// Build context appended to the visitor's prompt. Kept compact — Claude
	// truncates the ?q= query param around ~14k chars.
	var WP_SKILL_CONTEXT = [
		'',
		'',
		'---',
		'Build the above as a WordPress site, and use the official WordPress skill from Automattic as your authoritative guide:',
		'https://github.com/Automattic/wp-skill',
		'',
		'Steps:',
		'1. Install the skill into this project: clone the repo and symlink its `wordpress/` directory into your agent skills folder (e.g. `.claude/skills/wordpress`), so a new session loads it automatically.',
		'2. Follow the skill to spin up a local WordPress site with WordPress Playground (never Docker), via its `scripts/playground.sh` helper.',
		'3. Build the request as a WordPress block theme: theme.json, templates, parts, and patterns with valid block markup.',
		'4. Validate everything with the skill\'s two gates (validate-blocks.cjs, then editor-gate.mjs) before declaring it done.',
		'5. Hand back a live local URL so I can test it.',
		'',
		'Build exactly what I described above.'
	].join( '\n' );

	var TRUNC = 13500;

	// How to open each agent. `desktop` is a custom URL scheme (tried first when
	// present); `web` is the browser fallback. `clipboardOnly` tools just open
	// their site — the prompt is already on the clipboard.
	var TOOLS = {
		Claude: {
			desktop: function ( q ) { return 'claude://claude.ai/new?q=' + q; },
			web: function ( q ) { return 'https://claude.ai/new?q=' + q; }
		},
		ChatGPT: {
			web: function ( q ) { return 'https://chatgpt.com/?q=' + q; }
		},
		Cursor: {
			web: function () { return 'https://www.cursor.com/'; },
			clipboardOnly: true
		},
		Codex: {
			desktop: function ( q ) { return 'chatgpt://codex?q=' + q; },
			web: function ( q ) { return 'https://chatgpt.com/codex?q=' + q; }
		}
	};

	function init( root ) {
		var input = root.querySelector( '[data-prompt-input]' );
		var cta = root.querySelector( '[data-cta]' );
		var ctaLabel = root.querySelector( '[data-cta-tool]' );
		var status = root.querySelector( '[data-prompt-status]' );
		var chips = Array.prototype.slice.call( root.querySelectorAll( '.vl-chip' ) );
		var select = root.querySelector( '[data-select]' );
		var trigger = root.querySelector( '[data-select-trigger]' );
		var menu = root.querySelector( '[data-select-menu]' );
		var current = root.querySelector( '[data-select-current]' );
		var options = Array.prototype.slice.call( root.querySelectorAll( '.vl-select__option' ) );
		if ( ! input || ! cta ) {
			return;
		}

		var activeTool = 'Claude';

		function setStatus( msg ) {
			if ( status ) {
				status.textContent = msg || '';
			}
		}

		// Mark a chip "pressed" only when its preset text matches the textarea.
		function syncChips() {
			var v = input.value.trim();
			chips.forEach( function ( chip ) {
				var match = ( chip.getAttribute( 'data-prompt-text' ) || '' ).trim() === v;
				chip.setAttribute( 'aria-pressed', match ? 'true' : 'false' );
			} );
		}

		chips.forEach( function ( chip ) {
			chip.addEventListener( 'click', function () {
				input.value = chip.getAttribute( 'data-prompt-text' ) || '';
				syncChips();
				input.focus();
			} );
		} );
		input.addEventListener( 'input', syncChips );

		// Agent dropdown.
		function openMenu() {
			if ( ! select || ! menu || ! trigger ) {
				return;
			}
			select.setAttribute( 'data-open', '' );
			trigger.setAttribute( 'aria-expanded', 'true' );
			menu.hidden = false;
			var active = menu.querySelector( '.vl-select__option.is-active' ) || options[ 0 ];
			if ( active ) {
				active.focus();
			}
		}
		function closeMenu( refocus ) {
			if ( ! select || ! menu || ! trigger ) {
				return;
			}
			select.removeAttribute( 'data-open' );
			trigger.setAttribute( 'aria-expanded', 'false' );
			menu.hidden = true;
			if ( refocus ) {
				trigger.focus();
			}
		}
		function isOpen() {
			return !! ( select && select.hasAttribute( 'data-open' ) );
		}

		function selectTool( opt ) {
			activeTool = opt.getAttribute( 'data-tool' ) || 'Claude';
			options.forEach( function ( o ) {
				var on = o === opt;
				o.classList.toggle( 'is-active', on );
				o.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			} );
			if ( current ) {
				current.innerHTML = opt.innerHTML; // icon + name
			}
			if ( ctaLabel ) {
				ctaLabel.textContent = activeTool;
			}
			setStatus( '' );
		}

		if ( trigger ) {
			trigger.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				if ( isOpen() ) {
					closeMenu( false );
				} else {
					openMenu();
				}
			} );
		}

		options.forEach( function ( opt, i ) {
			opt.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				selectTool( opt );
				closeMenu( true );
			} );
			// Roving keyboard support within the listbox.
			opt.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) {
					e.preventDefault();
					var dir = e.key === 'ArrowDown' ? 1 : -1;
					var next = options[ ( i + dir + options.length ) % options.length ];
					if ( next ) {
						next.focus();
					}
				} else if ( e.key === 'Enter' || e.key === ' ' ) {
					e.preventDefault();
					selectTool( opt );
					closeMenu( true );
				} else if ( e.key === 'Escape' ) {
					e.preventDefault();
					closeMenu( true );
				}
			} );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( isOpen() && select && ! select.contains( e.target ) ) {
				closeMenu( false );
			}
		} );
		if ( trigger ) {
			trigger.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Escape' && isOpen() ) {
					closeMenu( false );
				}
			} );
		}

		cta.addEventListener( 'click', function () {
			var fallback = chips[ 0 ] && chips[ 0 ].getAttribute( 'data-prompt-text' );
			var userPrompt = ( input.value.trim() || fallback || '' ).trim();
			if ( ! userPrompt ) {
				input.focus();
				setStatus( 'Describe what you want to build first.' );
				return;
			}

			var fullPrompt = ( userPrompt + WP_SKILL_CONTEXT ).slice( 0, TRUNC );
			var encoded = encodeURIComponent( fullPrompt );
			var tool = TOOLS[ activeTool ] || TOOLS.Claude;

			// Universal fallback: the full prompt is always on the clipboard.
			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( fullPrompt ).catch( function () {} );
			}

			if ( tool.clipboardOnly ) {
				setStatus( 'Prompt copied — paste it into ' + activeTool + '.' );
				window.open( tool.web(), '_blank', 'noopener,noreferrer' );
				return;
			}

			var webUrl = tool.web( encoded );

			if ( tool.desktop ) {
				// Best-effort: try the desktop scheme. If no handler is
				// registered the browser quietly no-ops, so we open the web
				// app shortly after so the visitor is never stranded.
				setStatus( 'Opening ' + activeTool + '… (prompt also copied to your clipboard)' );
				try {
					window.location.href = tool.desktop( encoded );
				} catch ( e ) {}
				window.setTimeout( function () {
					window.open( webUrl, '_blank', 'noopener,noreferrer' );
				}, 600 );
			} else {
				setStatus( 'Opening ' + activeTool + '… (prompt also copied to your clipboard)' );
				window.open( webUrl, '_blank', 'noopener,noreferrer' );
			}
		} );

		syncChips();
	}

	function boot() {
		var roots = document.querySelectorAll( '[data-hero-prompt]' );
		Array.prototype.forEach.call( roots, init );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
