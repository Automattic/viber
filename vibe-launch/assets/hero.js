/* Vibe Launch — hero prompt.
 *
 * Clicking "Start building in <tool>" copies the visitor's prompt (wrapped with
 * the official WordPress skill, Automattic/wp-skill, as the build guide) to the
 * clipboard and opens a modal with step-by-step instructions for pasting it
 * into the selected AI agent.
 */
( function () {
	'use strict';

	// Build context appended to the visitor's prompt before copying.
	var WP_SKILL_CONTEXT = [
		'',
		'',
		'---',
		'Build the above as a WordPress site, and use the official WordPress skill from Automattic as your authoritative guide:',
		'https://github.com/Automattic/wp-skill',
		'',
		'Steps:',
		'1. Install/reference the skill: clone the repo; if your agent supports skills, symlink its `wordpress/` directory into your skills folder (e.g. `.claude/skills/wordpress`, `.codex/skills/`, `.agents/skills/`). Otherwise just follow it as a guide.',
		'2. Follow the skill to spin up a local WordPress site with WordPress Playground (never Docker), via its `scripts/playground.sh` helper.',
		'3. Build the request as a WordPress block theme: theme.json, templates, parts, and patterns with valid block markup.',
		'4. Validate everything with the skill\'s two gates (validate-blocks.cjs, then editor-gate.mjs) before declaring it done.',
		'5. Hand back a live local URL so I can test it.',
		'',
		'Build exactly what I described above.'
	].join( '\n' );

	var TRUNC = 13500;

	// Per-agent paste instructions shown in the modal. `code` spans use backticks.
	var INSTRUCTIONS = {
		'Claude Code': [
			'Open your terminal and create a project folder: `mkdir my-site && cd my-site`',
			'Start Claude Code by running `claude` (install once: `npm i -g @anthropic-ai/claude-code`).',
			'Paste the prompt and press Enter.'
		],
		'WordPress Studio': [
			'Open WordPress Studio and add a new local site (get it at developer.wordpress.com/studio).',
			'Open the Assistant tab for that site.',
			'Paste the prompt into the Assistant and send.'
		],
		'Codex': [
			'In a project folder, run `codex` (install: `npm i -g @openai/codex`) — or open chatgpt.com/codex.',
			'Start a new task / session.',
			'Paste the prompt and submit.'
		],
		'Cursor': [
			'Open Cursor and open an empty folder as your workspace.',
			'Open the Agent panel (%MOD%-I) or chat (%MOD%-L).',
			'Paste the prompt and send.'
		],
		'Antigravity': [
			'Open Google Antigravity and open or create a workspace folder.',
			'Open the Agent panel (Agent Manager).',
			'Paste the prompt and start the agent.'
		],
		'Windsurf': [
			'Open Windsurf and open a folder as your workspace.',
			'Open the Cascade panel (%MOD%-L).',
			'Paste the prompt and send.'
		],
		'Gemini CLI': [
			'Open your terminal in a project folder.',
			'Run `gemini` (install: `npm i -g @google/gemini-cli`).',
			'Paste the prompt and press Enter.'
		],
		'Open Code': [
			'Open your terminal in a project folder.',
			'Run `opencode` (install: `curl -fsSL https://opencode.ai/install | bash`).',
			'Paste the prompt and press Enter.'
		]
	};

	var DEFAULT_TOOL = 'Claude Code';

	// Copy text to the clipboard, with a legacy execCommand fallback. Returns a
	// promise resolving to true on success.
	function legacyCopy( text ) {
		try {
			var ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.setAttribute( 'readonly', '' );
			ta.style.position = 'fixed';
			ta.style.top = '-9999px';
			document.body.appendChild( ta );
			ta.select();
			var ok = document.execCommand( 'copy' );
			document.body.removeChild( ta );
			return ok;
		} catch ( e ) {
			return false;
		}
	}
	function copyText( text ) {
		if ( navigator.clipboard && navigator.clipboard.writeText ) {
			return navigator.clipboard.writeText( text ).then(
				function () { return true; },
				function () { return legacyCopy( text ); }
			);
		}
		return Promise.resolve( legacyCopy( text ) );
	}

	// macOS uses ⌘; every other platform uses Ctrl. Detect once.
	var IS_MAC = /mac/i.test(
		( navigator.userAgentData && navigator.userAgentData.platform ) ||
		navigator.platform || navigator.userAgent || ''
	);
	var MOD_KEY = IS_MAC ? '⌘' : 'Ctrl';

	// Escape HTML, substitute the %MOD% key token, then render `code` spans.
	function fmtStep( s ) {
		var esc = s.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
		esc = esc.replace( /%MOD%/g, MOD_KEY );
		return esc.replace( /`([^`]+)`/g, '<code>$1</code>' );
	}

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
		var modal = root.querySelector( '[data-modal]' );
		var modalApp = root.querySelector( '[data-modal-app]' );
		var modalSteps = root.querySelector( '[data-modal-steps]' );
		var modalCopy = root.querySelector( '[data-modal-copy]' );
		var modalDialog = modal && modal.querySelector( '.vl-modal__dialog' );
		var closeEls = root.querySelectorAll( '[data-modal-close]' );
		if ( ! input || ! cta ) {
			return;
		}

		var activeTool = DEFAULT_TOOL;
		var lastPrompt = '';
		var lastFocus = null;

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

		/* ---- Agent dropdown ---- */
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
			activeTool = opt.getAttribute( 'data-tool' ) || DEFAULT_TOOL;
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
			trigger.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Escape' && isOpen() ) {
					closeMenu( false );
				}
			} );
		}

		options.forEach( function ( opt, i ) {
			opt.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				selectTool( opt );
				closeMenu( true );
			} );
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

		/* ---- Instructions modal ---- */
		function renderSteps( tool ) {
			if ( ! modalSteps ) {
				return;
			}
			modalSteps.innerHTML = '';
			( INSTRUCTIONS[ tool ] || [] ).forEach( function ( s ) {
				var li = document.createElement( 'li' );
				li.innerHTML = fmtStep( s );
				modalSteps.appendChild( li );
			} );
		}
		function openModal() {
			if ( ! modal ) {
				return;
			}
			if ( modalApp ) {
				modalApp.textContent = activeTool;
			}
			renderSteps( activeTool );
			lastFocus = document.activeElement;
			modal.hidden = false;
			document.body.style.overflow = 'hidden';
			if ( modalDialog ) {
				modalDialog.focus();
			}
		}
		function closeModal() {
			if ( ! modal || modal.hidden ) {
				return;
			}
			modal.hidden = true;
			document.body.style.overflow = '';
			if ( lastFocus && lastFocus.focus ) {
				lastFocus.focus();
			}
		}

		Array.prototype.forEach.call( closeEls, function ( el ) {
			el.addEventListener( 'click', closeModal );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && modal && ! modal.hidden ) {
				closeModal();
			}
		} );
		if ( modalCopy ) {
			modalCopy.addEventListener( 'click', function () {
				copyText( lastPrompt ).then( function () {
					var orig = modalCopy.getAttribute( 'data-label' ) || modalCopy.textContent;
					modalCopy.setAttribute( 'data-label', orig );
					modalCopy.textContent = 'Copied!';
					window.setTimeout( function () {
						modalCopy.textContent = orig;
					}, 1500 );
				} );
			} );
		}

		/* ---- Primary action: copy + show instructions ---- */
		cta.addEventListener( 'click', function () {
			var fallback = chips[ 0 ] && chips[ 0 ].getAttribute( 'data-prompt-text' );
			var userPrompt = ( input.value.trim() || fallback || '' ).trim();
			if ( ! userPrompt ) {
				input.focus();
				setStatus( 'Describe what you want to build first.' );
				return;
			}
			lastPrompt = ( userPrompt + WP_SKILL_CONTEXT ).slice( 0, TRUNC );
			copyText( lastPrompt ).then( function ( ok ) {
				setStatus( ok ? 'Prompt copied to your clipboard.' : '' );
				openModal();
			} );
		} );

		syncChips();
		initWapuu( root );
	}

	/* ---- Rotating Wapuu mascots: swap one slot every 3 seconds ---- */
	function initWapuu( root ) {
		var imgs = Array.prototype.slice.call( root.querySelectorAll( '[data-wapuu]' ) );
		var list = ( window.vibeLaunchData && window.vibeLaunchData.wapuus ) || [];
		// Need at least one spare beyond the visible slots to swap without dupes.
		if ( imgs.length < 2 || list.length <= imgs.length ) {
			return;
		}

		var ROTATE_MS = 3000;
		// Track which list index each slot is currently showing.
		var shown = imgs.map( function ( img ) {
			return list.indexOf( img.getAttribute( 'src' ) );
		} );

		window.setInterval( function () {
			var slot = Math.floor( Math.random() * imgs.length );
			// Pick an image not currently shown in any slot.
			var i;
			do {
				i = Math.floor( Math.random() * list.length );
			} while ( shown.indexOf( i ) !== -1 );

			var img = imgs[ slot ];
			var pre = new Image();
			pre.onload = function () {
				img.classList.add( 'is-fading' );
				window.setTimeout( function () {
					img.src = list[ i ];
					shown[ slot ] = i;
					img.classList.remove( 'is-fading' );
				}, 400 );
			};
			pre.src = list[ i ];
		}, ROTATE_MS );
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
