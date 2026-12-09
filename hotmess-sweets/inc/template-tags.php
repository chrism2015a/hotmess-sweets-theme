<?php
/**
 * Custom template tags for Hotmess Sweets.
 *
 * @package Hotmess_Sweets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'hotmess_sweets_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time and author.
	 */
	function hotmess_sweets_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		echo '<span class="posted-on">' . sprintf( esc_html_x( 'on %s', 'post date', 'hotmess-sweets' ), $time_string ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
endif;

if ( ! function_exists( 'hotmess_sweets_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function hotmess_sweets_posted_by() {
		echo '<span class="byline"> ' . esc_html_x( 'by', 'post author', 'hotmess-sweets' ) . ' <span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
endif;

if ( ! function_exists( 'hotmess_sweets_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function hotmess_sweets_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( esc_html__( ', ', 'hotmess-sweets' ) );
			if ( $categories_list ) {
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'hotmess-sweets' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput
			}

			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'hotmess-sweets' ) );
			if ( $tags_list ) {
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'hotmess-sweets' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'hotmess-sweets' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'hotmess-sweets' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'hotmess_sweets_post_navigation' ) ) :
	/**
	 * Displays navigation to next/previous posts.
	 */
	function hotmess_sweets_post_navigation() {
		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'hotmess-sweets' ) . '</span> <span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'hotmess-sweets' ) . '</span> <span class="nav-title">%title</span>',
				'class'     => 'hs-post-nav-wrap',
			)
		);
	}
endif;

if ( ! function_exists( 'hotmess_sweets_comment_avatar' ) ) :
	/**
	 * Returns the HTML avatar for a comment.
	 *
	 * @param object $comment Comment object.
	 * @param array  $args    Array of arguments.
	 * @param array  $embed   Array of embed arguments.
	 */
	function hotmess_sweets_comment_avatar( $comment, $args, $embed ) {
		echo get_avatar( $comment, $args['avatar_size'] );
	}
endif;