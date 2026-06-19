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
			wp_localize_script(
				'vibe-launch-hero',
				'vibeLaunchData',
				array( 'wapuus' => vibe_launch_wapuus() )
			);
		}
	}
}
add_action( 'enqueue_block_assets', 'vibe_launch_assets' );

if ( ! function_exists( 'vibe_launch_wapuus' ) ) {
	/**
	 * URLs of the bundled Wapuu images the hero rotates through. Reads whatever
	 * PNGs live in assets/wapuus/, so dropping a new file in adds it to the mix.
	 *
	 * Wapuu is the WordPress project mascot; these are community designs from
	 * wapuu.studio, bundled with the theme.
	 *
	 * @return string[] Absolute image URLs.
	 */
	function vibe_launch_wapuus() {
		$files = glob( get_theme_file_path( 'assets/wapuus' ) . '/*.png' );
		if ( ! $files ) {
			return array();
		}
		sort( $files );
		return array_map(
			static function ( $file ) {
				return get_theme_file_uri( 'assets/wapuus/' . basename( $file ) );
			},
			$files
		);
	}
}
