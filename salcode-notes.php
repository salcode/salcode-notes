<?php
/**
 * Plugin Name: salcode Notes
 * Description: Adds a textarea panel to the Post sidebar in the block editor, saved as post meta.
 */

defined( 'ABSPATH' ) || exit;

const PST_META_KEY = 'sidebar_textarea';

add_action( 'init', function () {
	register_post_meta( 'post', PST_META_KEY, [
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
		'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
			return current_user_can( 'edit_post', $post_id );
		},
	] );
} );

add_action( 'enqueue_block_editor_assets', function () {
	$screen = get_current_screen();
	if ( ! $screen || $screen->post_type !== 'post' ) {
		return;
	}

	$file = __DIR__ . '/salcode-notes.js';
	wp_enqueue_script(
		'pst-sidebar-textarea',
		plugins_url( 'salcode-notes.js', __FILE__ ),
		[ 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-i18n' ],
		(string) filemtime( $file ),
		true
	);
} );
