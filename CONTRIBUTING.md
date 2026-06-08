# Contributing

Thank you for considering a contribution to WP Enterprise Theme Starter.

## Development Setup

1. Clone the repository
2. Run `composer install`
3. Symlink or copy the theme into `wp-content/themes/`
4. Activate the theme in WordPress

## Coding Standards

This project follows [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).

```bash
composer phpcs    # Check
composer phpcbf   # Auto-fix
```

## Pull Request Guidelines

- Keep changes focused and minimal
- Follow existing architecture patterns (services implement `HookableInterface`)
- Add PHPDoc blocks to new public methods
- Ensure CI passes before requesting review
- Use conventional commit messages when possible

## Architecture

New features should be registered as services in `src/App.php` and resolved through the container. Avoid procedural code in template files beyond simple output.
