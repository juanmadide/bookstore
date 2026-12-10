<?php
/**
 * Plugin Name:       Bookstore
 * Plugin URI:        https://github.com/juanmadide/bookstore
 * Description:       Registers a Book custom post type, a Genre taxonomy and an ISBN field for books.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Juanma
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bookstore
 *
 * @package Bookstore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'bookstore_register_book_post_type' );

/**
 * Registers the Book custom post type.
 */
function bookstore_register_book_post_type() {
	$labels = array(
		'name'          => _x( 'Books', 'Post type general name', 'bookstore' ),
		'singular_name' => _x( 'Book', 'Post type singular name', 'bookstore' ),
		'add_new_item'  => __( 'Add New Book', 'bookstore' ),
		'edit_item'     => __( 'Edit Book', 'bookstore' ),
		'all_items'     => __( 'All Books', 'bookstore' ),
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-book',
		'rewrite'      => array( 'slug' => 'books' ),
		'supports'     => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'custom-fields' ),
	);

	register_post_type( 'book', $args );
}

add_action( 'init', 'bookstore_register_genre_taxonomy' );

/**
 * Registers the Genre taxonomy for books.
 */
function bookstore_register_genre_taxonomy() {
	$labels = array(
		'name'          => _x( 'Genres', 'Taxonomy general name', 'bookstore' ),
		'singular_name' => _x( 'Genre', 'Taxonomy singular name', 'bookstore' ),
		'add_new_item'  => __( 'Add New Genre', 'bookstore' ),
		'all_items'     => __( 'All Genres', 'bookstore' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'genre' ),
	);

	register_taxonomy( 'genre', 'book', $args );
}

add_action( 'init', 'bookstore_register_isbn_meta' );

/**
 * Registers the ISBN post meta for books and exposes it in the REST API.
 */
function bookstore_register_isbn_meta() {
	register_post_meta(
		'book',
		'isbn',
		array(
			'type'              => 'string',
			'description'       => __( 'International Standard Book Number.', 'bookstore' ),
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}

add_filter( 'the_content', 'bookstore_display_isbn' );

/**
 * Appends the ISBN below the content of single book pages.
 *
 * @param string $content The post content.
 * @return string The content with the ISBN appended.
 */
function bookstore_display_isbn( $content ) {
	if ( ! is_singular( 'book' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$isbn = get_post_meta( get_the_ID(), 'isbn', true );

	if ( '' === $isbn ) {
		return $content;
	}

	return $content . sprintf(
		'<p class="bookstore-isbn"><strong>%s</strong> %s</p>',
		esc_html__( 'ISBN:', 'bookstore' ),
		esc_html( $isbn )
	);
}
