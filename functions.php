<?php
add_action( 'wp_enqueue_scripts', 'listzen_enqueue_styles' );

function listzen_enqueue_styles() {
	wp_enqueue_style(
		'listzen-parent-style',
		get_parent_theme_file_uri( 'style.css' )
	);
}