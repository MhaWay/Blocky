<?php
/**
 * Blocky Theme — functions.php
 *
 * Keeps the footer copyright dynamic (site name + current year) instead of
 * hardcoding a vendor name, and exposes a filter so site owners can override it.
 *
 * @package Blocky
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replace the shipped footer copy with a dynamic, filterable default.
 *
 * Only the exact shipped string is replaced, so site-owner customisations
 * inside the part are preserved.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function blocky_filter_footer_copyright( string $block_content, array $block ): string {
	if ( false === strpos( $block_content, 'site-footer__copy' ) ) {
		return $block_content;
	}
	$shipped   = "© 2025 Blocky. All rights reserved.";
	$default   = sprintf( "© %s %s. All rights reserved.", gmdate( 'Y' ), (string) get_bloginfo( 'name' ) );
	$copyright = apply_filters( 'blocky_footer_copyright', $default, $block );
	if ( false === strpos( $block_content, $shipped ) ) {
		return $block_content;
	}
	return str_replace( $shipped, $copyright, $block_content );
}
add_filter( 'render_block', 'blocky_filter_footer_copyright', 10, 2 );
