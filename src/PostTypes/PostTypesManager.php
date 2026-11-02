<?php

namespace WordPressBoilerplatePlugin\PostTypes;

use WordPressBoilerplatePlugin\Container;

/**
 * Manages registration of post types.
 */
class PostTypesManager
{
	private Container $container;

	public function __construct(Container $container)
	{
		$this->container = $container;

		$this->registerAllPostTypes();
	}

	/**
	 * Registers (calls `__construct` on) every file in the `src/PostTypes/` directory and all of its subfolders that ends with `PostType.php`.
	 *
	 * @return	void
	 */
	private function registerAllPostTypes(): void
	{
		$baseDir = FDWPBP_DIR . '/src/PostTypes';
		foreach (fdwpbpGlobRecursive("$baseDir**/*PostType.php") as $file)
		{
			$class = '\\' . __NAMESPACE__ . '\\' . fdwpbpConvertFilePathToRelativeNamespace($file, $baseDir);
			if (class_exists($class))
				$this->container->make($class);
		}
	}
}
