<?php

namespace WordPressBoilerplatePlugin\Menus;

class MainMenu extends Base
{
	protected string $menuSlug = FDWPBP_MENUS_SLUG . '_settings';

	// Uncomment if you want to add hooks or initialize variables
	/*public function __construct()
	{
		parent::__construct();

		// Uncomment if you want to change select options programmatically
		// add_filter('fdwpbp/menus/main/fields', [$this, 'populateSelectValues']);

		// Uncomment if you want to sanitize a specific field before saving (Or use `fdwpbp/menus/before_validate_settings` filter to access all input values)
		// add_filter('fdwpbp/menus/validate_input_example_field', [$this, 'sanitizeExampleField']);
	}*/

	/**
	 * Adds the submenu.
	 *
	 * @param	array	$submenus
	 *
	 * @return	array
	 *
	 * @hooked	filter: `fdwpbp/menus/submenus` - 10
	 */
	public function addSubmenu(array $submenus): array
	{
		$submenus['settings'] = [
			'page_title' => esc_html__('WordPress Boilerplate Plugin', 'wordpress-boilerplate-plugin'),
			'menu_title' => esc_html__('Boilerplate Plugin', 'wordpress-boilerplate-plugin'),
			'callback'   => [$this, 'displayContent'],
			'position'   => 1,
		];

		return $submenus;
	}

	/**
	 * Returns tabs for this submenu.
	 *
	 * @return	array
	 */
	public function getTabs(): array
	{
		return apply_filters('fdwpbp/menus/main/tabs', [
			'general' => esc_html__('General Settings', 'wordpress-boilerplate-plugin'),
			'second'  => esc_html__('Second Tab', 'wordpress-boilerplate-plugin'),
		]);
	}

	/**
	 * Returns fields for this submenu.
	 *
	 * @return	array
	 */
	public function getFields(): array
	{
		return apply_filters('fdwpbp/menus/main/fields', [
			'example_field'       => [
				'id'      => 'example_field',
				'label'   => esc_html__('Example Field', 'wordpress-boilerplate-plugin'),
				'section' => 'general',
				'type'    => 'text',
				'default' => 'Hello',
				'args'    => [
					'description' => esc_html__('Example description.', 'wordpress-boilerplate-plugin'),
					'placeholder' => esc_html__('Placeholder', 'wordpress-boilerplate-plugin'),
				],
			],
			'test_field'          => [
				'id'      => 'test_field',
				'label'   => esc_html__('Second Tab Field', 'wordpress-boilerplate-plugin'),
				'section' => 'second',
				'type'    => 'text',
				'args'    => [
					'description' => nl2br(esc_html__("Second tab description. \nSecond line.", 'wordpress-boilerplate-plugin')),
				],
			],
			'test_number_field'   => [
				'id'      => 'test_number_field',
				'label'   => esc_html__('Number Field', 'wordpress-boilerplate-plugin'),
				'section' => 'second',
				'type'    => 'number',
				'default' => 0,
			],
			'test_checkbox_field' => [
				'id'      => 'test_checkbox_field',
				'label'   => esc_html__('Checkbox Field', 'wordpress-boilerplate-plugin'),
				'section' => 'second',
				'type'    => 'checkbox',
				'default' => true,
			], // A demonstration of how to use checkboxes can be found in `Asset.php` class
			'test_textarea_field' => [
				'id'      => 'test_textarea_field',
				'label'   => esc_html__('Textarea Field', 'wordpress-boilerplate-plugin'),
				'section' => 'second',
				'type'    => 'textarea',
				'args'    => [
					'placeholder' => esc_html__('Placeholder', 'wordpress-boilerplate-plugin'),
				],
			],
			'test_select_field' => [
				'id'      => 'test_select_field',
				'label'   => esc_html__('Select Field', 'wordpress-boilerplate-plugin'),
				'section' => 'second',
				'type'    => 'select',
				'args'    => [
					'options'  => [
						// Either keep the options empty here and populate them using the `fdwpbp/menus/main/fields` filter like below
						// '' => '',

						// Or add options manually yourself
						'key1' => esc_html__('Value 01', 'wordpress-boilerplate-plugin'),
						'key2' => esc_html__('Value 02', 'wordpress-boilerplate-plugin'),
					],
					// 'multiple' => true,
				],
			],
		]);
	}

	/**
	 * Adds some example values to the select field.
	 *
	 * @param	array	$fields
	 *
	 * @return	array
	 *
	 * @hooked	filter: `fdwpbp/menus/main/fields` - 10
	 */
	public function populateSelectValues(array $fields): array
	{
		if (empty($fields['test_select_field'])) return $fields;

		$fields['test_select_field']['args']['options'] = [];
		foreach ([1, 2, 3, 4, 5] as $number)
			$fields['test_select_field']['args']['options']["key$number"] = "Value 0$number";

		return $fields;
	}

	/**
	 * Sanitizes the `example_field` option.
	 *
	 * @param	string	$value		Submitted value.
	 *
	 * @return	string				Sanitized value.
	 *
	 * @hooked	filter: `fdwpbp/menus/validate_input_example_field` - 10
	 */
	public function sanitizeExampleField(array $value): string
	{
		if ($value == 'this')
			$value = 'that';

		return $value;
	}
}
