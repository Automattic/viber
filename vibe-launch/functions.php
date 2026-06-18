<?php
/**
 * Vibe Launch theme functions.
 *
 * Minimal: register block-pattern category and enqueue the hero widget's
 * stylesheet and the deep-link script that opens a desktop AI agent.
 *
 * @package vibe-launch
 */

if ( ! function_exists( 'vibe_launch_setup' ) ) {
	/**
	 * Basic theme support.
	 */
	function vibe_launch_setup() {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_editor_style( 'assets/hero.css' );
	}
}
add_action( 'after_setup_theme', 'vibe_launch_setup' );

if ( ! function_exists( 'vibe_launch_assets' ) ) {
	/**
	 * Enqueue the hero stylesheet (frontend + editor) and the deep-link script.
	 *
	 * Styles load on enqueue_block_assets so the prompt box also renders styled
	 * inside the editor. The script only needs to run on the frontend.
	 */
	function vibe_launch_assets() {
		$css_path = get_theme_file_path( 'assets/hero.css' );
		wp_enqueue_style(
			'vibe-launch-hero',
			get_theme_file_uri( 'assets/hero.css' ),
			array(),
			file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0'
		);

		if ( ! is_admin() ) {
			$js_path = get_theme_file_path( 'assets/hero.js' );
			wp_enqueue_script(
				'vibe-launch-hero',
				get_theme_file_uri( 'assets/hero.js' ),
				array(),
				file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0',
				true
			);
		}
	}
}
add_action( 'enqueue_block_assets', 'vibe_launch_assets' );
