<?php

namespace WordPressBoilerplatePlugin\PostTypes;

/**
 * Custom Post Type: Book (Example CPT)
 */
class BookPostType
{
	public function __construct()
	{
		// Uncomment if you want to register a custom post type
		// add_action('init', [$this, 'registerPostType']);
	}

	/**
	 * Registers "Book" post type.
	 *
	 * @return	void
	 *
	 * @hooked	action: `init` - 10
	 */
	public function registerPostType(): void
	{
		$args = [
			'labels'                => [
				'name'               => esc_html__('Books', 'wordpress-boilerplate-plugin'),
				'singular_name'      => esc_html__('Book', 'wordpress-boilerplate-plugin'),
				'add_new'            => esc_html__('Add New', 'wordpress-boilerplate-plugin'),
				'add_new_item'       => esc_html__('Add New Book', 'wordpress-boilerplate-plugin'),
				'edit_item'          => esc_html__('Edit Book', 'wordpress-boilerplate-plugin'),
				'new_item'           => esc_html__('New Book', 'wordpress-boilerplate-plugin'),
				'view_item'          => esc_html__('View Book', 'wordpress-boilerplate-plugin'),
				'search_items'       => esc_html__('Search Books', 'wordpress-boilerplate-plugin'),
				'not_found'          => esc_html__('No books found', 'wordpress-boilerplate-plugin'),
				'not_found_in_trash' => esc_html__('No books found in trash', 'wordpress-boilerplate-plugin'),
				'all_items'          => esc_html__('All Books', 'wordpress-boilerplate-plugin'),
			],
			'description'           => esc_html__('Example CPT', 'wordpress-boilerplate-plugin'),
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 10,
			'menu_icon'             => 'dashicons-book',
			'show_in_nav_menus'     => false,
			'show_in_rest'          => true,
			'rest_base'             => 'books',
			'hierarchical'          => false,
			'capability_type'       => 'post',
			'supports'              => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
		];

		register_post_type('fdwpbp_book', $args);
	}
}
