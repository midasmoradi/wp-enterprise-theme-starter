<?php
/**
 * Lightweight dependency injection container.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Container;

use Closure;
use RuntimeException;

/**
 * Simple service container with singleton support.
 */
final class Container {

	/**
	 * Registered bindings.
	 *
	 * @var array<string, Closure|object>
	 */
	private array $bindings = [];

	/**
	 * Resolved singleton instances.
	 *
	 * @var array<string, object>
	 */
	private array $instances = [];

	/**
	 * Bind a service as singleton.
	 *
	 * @param string       $abstract Service identifier (usually class name).
	 * @param Closure|null $factory  Optional factory closure.
	 */
	public function singleton( string $abstract, ?Closure $factory = null ): void {
		$this->bindings[ $abstract ] = $factory ?? fn() => new $abstract();
	}

	/**
	 * Resolve a service from the container.
	 *
	 * @template T
	 * @param class-string<T> $abstract Service identifier.
	 * @return T
	 */
	public function get( string $abstract ): object {
		if ( isset( $this->instances[ $abstract ] ) ) {
			return $this->instances[ $abstract ];
		}

		if ( ! isset( $this->bindings[ $abstract ] ) ) {
			if ( class_exists( $abstract ) ) {
				$this->bindings[ $abstract ] = fn() => new $abstract();
			} else {
				throw new RuntimeException(
					sprintf( 'Service [%s] is not bound in the container.', $abstract )
				);
			}
		}

		$factory = $this->bindings[ $abstract ];
		$instance = $factory instanceof Closure ? $factory( $this ) : $factory;

		$this->instances[ $abstract ] = $instance;

		return $instance;
	}

	/**
	 * Check if a service is bound.
	 *
	 * @param string $abstract Service identifier.
	 */
	public function has( string $abstract ): bool {
		return isset( $this->bindings[ $abstract ] ) || isset( $this->instances[ $abstract ] );
	}
}
