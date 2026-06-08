<?php
/**
 * Application bootstrap — wires the service container and registers providers.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme;

use WPEnterpriseTheme\Admin\ThemeOptionsPage;
use WPEnterpriseTheme\Ajax\NewsletterHandler;
use WPEnterpriseTheme\Api\PortfolioRestController;
use WPEnterpriseTheme\Assets\AssetManager;
use WPEnterpriseTheme\Container\Container;
use WPEnterpriseTheme\Core\Setup;
use WPEnterpriseTheme\Options\ThemeOptions;
use WPEnterpriseTheme\PostTypes\PortfolioPostType;
use WPEnterpriseTheme\Security\SecurityManager;

/**
 * Main application class.
 */
final class App {

	/**
	 * Service container instance.
	 *
	 * @var Container
	 */
	private Container $container;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->container = new Container();
		$this->register_bindings();
	}

	/**
	 * Boot the theme application.
	 */
	public function boot(): void {
		$this->container->get( Setup::class )->register();
		$this->container->get( AssetManager::class )->register();
		$this->container->get( SecurityManager::class )->register();
		$this->container->get( ThemeOptions::class )->register();
		$this->container->get( ThemeOptionsPage::class )->register();
		$this->container->get( PortfolioPostType::class )->register();
		$this->container->get( PortfolioRestController::class )->register();
		$this->container->get( NewsletterHandler::class )->register();
	}

	/**
	 * Register service bindings in the container.
	 */
	private function register_bindings(): void {
		$this->container->singleton( Container::class, fn() => $this->container );
		$this->container->singleton( Setup::class );
		$this->container->singleton( AssetManager::class );
		$this->container->singleton( SecurityManager::class );
		$this->container->singleton( ThemeOptions::class );
		$this->container->singleton( ThemeOptionsPage::class );
		$this->container->singleton( PortfolioPostType::class );
		$this->container->singleton( PortfolioRestController::class );
		$this->container->singleton( NewsletterHandler::class );
	}
}
