<?php
/**
 * Contract for hookable services.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Contracts;

/**
 * Interface for classes that register WordPress hooks.
 */
interface HookableInterface {

	/**
	 * Register WordPress hooks.
	 */
	public function register(): void;
}
