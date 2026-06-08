<?php
/**
 * Theme options — centralized settings with sanitization.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Options;

use WPEnterpriseTheme\Contracts\HookableInterface;
use WPEnterpriseTheme\Security\SecurityManager;

/**
 * Manages theme options via Settings API and Customizer.
 */
final class ThemeOptions implements HookableInterface {

	public const OPTION_GROUP = 'wpe_theme_options';
	public const OPTION_NAME  = 'wpe_theme_settings';

	/**
	 * Default option values.
	 *
	 * @var array<string, mixed>
	 */
	private array $defaults = [
		'company_name'    => 'Enterprise Corp',
		'company_tagline' => 'Building the future, one line of code at a time.',
		'contact_email'   => 'hello@enterprise.example',
		'phone_number'    => '+1 (555) 000-0000',
		'show_newsletter' => true,
		'hero_title'      => 'Enterprise WordPress Solutions',
		'hero_subtitle'   => 'Scalable, secure, and built for performance.',
		'accent_color'    => '#6366f1',
	];

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'customize_register', [ $this, 'register_customizer' ] );
	}

	/**
	 * Register settings with WordPress Settings API.
	 */
	public function register_settings(): void {
		register_setting(
			self::OPTION_GROUP,
			self::OPTION_NAME,
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this, 'sanitize_options' ],
				'default'           => $this->defaults,
			]
		);

		add_settings_section(
			'wpe_general_section',
			esc_html__( 'General Settings', 'wp-enterprise-theme-starter' ),
			null,
			self::OPTION_GROUP
		);

		$fields = [
			'company_name'    => esc_html__( 'Company Name', 'wp-enterprise-theme-starter' ),
			'company_tagline' => esc_html__( 'Tagline', 'wp-enterprise-theme-starter' ),
			'contact_email'   => esc_html__( 'Contact Email', 'wp-enterprise-theme-starter' ),
			'phone_number'    => esc_html__( 'Phone Number', 'wp-enterprise-theme-starter' ),
			'hero_title'      => esc_html__( 'Hero Title', 'wp-enterprise-theme-starter' ),
			'hero_subtitle'   => esc_html__( 'Hero Subtitle', 'wp-enterprise-theme-starter' ),
		];

		foreach ( $fields as $key => $label ) {
			add_settings_field(
				$key,
				$label,
				[ $this, 'render_text_field' ],
				self::OPTION_GROUP,
				'wpe_general_section',
				[ 'key' => $key ]
			);
		}

		add_settings_field(
			'show_newsletter',
			esc_html__( 'Show Newsletter', 'wp-enterprise-theme-starter' ),
			[ $this, 'render_checkbox_field' ],
			self::OPTION_GROUP,
			'wpe_general_section',
			[ 'key' => 'show_newsletter' ]
		);
	}

	/**
	 * Register Customizer settings.
	 *
	 * @param \WP_Customize_Manager $wp_customize Customizer instance.
	 */
	public function register_customizer( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section( 'wpe_theme_section', [
			'title'    => esc_html__( 'Enterprise Theme', 'wp-enterprise-theme-starter' ),
			'priority' => 30,
		] );

		$wp_customize->add_setting( 'wpe_accent_color', [
			'default'           => $this->defaults['accent_color'],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		] );

		$wp_customize->add_control( new \WP_Customize_Color_Control(
			$wp_customize,
			'wpe_accent_color',
			[
				'label'   => esc_html__( 'Accent Color', 'wp-enterprise-theme-starter' ),
				'section' => 'wpe_theme_section',
			]
		) );
	}

	/**
	 * Render a text settings field.
	 *
	 * @param array<string, string> $args Field arguments.
	 */
	public function render_text_field( array $args ): void {
		$key     = $args['key'];
		$options = $this->get_all();
		$value   = $options[ $key ] ?? '';

		printf(
			'<input type="text" name="%s[%s]" value="%s" class="regular-text" />',
			esc_attr( self::OPTION_NAME ),
			esc_attr( $key ),
			esc_attr( (string) $value )
		);
	}

	/**
	 * Render a checkbox settings field.
	 *
	 * @param array<string, string> $args Field arguments.
	 */
	public function render_checkbox_field( array $args ): void {
		$key     = $args['key'];
		$options = $this->get_all();
		$checked = ! empty( $options[ $key ] );

		printf(
			'<input type="checkbox" name="%s[%s]" value="1" %s />',
			esc_attr( self::OPTION_NAME ),
			esc_attr( $key ),
			checked( $checked, true, false )
		);
	}

	/**
	 * Sanitize option array.
	 *
	 * @param array<string, mixed> $input Raw input.
	 * @return array<string, mixed>
	 */
	public function sanitize_options( array $input ): array {
		$sanitized = $this->defaults;

		if ( isset( $input['company_name'] ) ) {
			$sanitized['company_name'] = SecurityManager::sanitize_text( (string) $input['company_name'] );
		}
		if ( isset( $input['company_tagline'] ) ) {
			$sanitized['company_tagline'] = sanitize_textarea_field( (string) $input['company_tagline'] );
		}
		if ( isset( $input['contact_email'] ) ) {
			$sanitized['contact_email'] = SecurityManager::sanitize_email( (string) $input['contact_email'] );
		}
		if ( isset( $input['phone_number'] ) ) {
			$sanitized['phone_number'] = SecurityManager::sanitize_text( (string) $input['phone_number'] );
		}
		if ( isset( $input['hero_title'] ) ) {
			$sanitized['hero_title'] = SecurityManager::sanitize_text( (string) $input['hero_title'] );
		}
		if ( isset( $input['hero_subtitle'] ) ) {
			$sanitized['hero_subtitle'] = sanitize_textarea_field( (string) $input['hero_subtitle'] );
		}

		$sanitized['show_newsletter'] = ! empty( $input['show_newsletter'] );

		return $sanitized;
	}

	/**
	 * Get a single option value.
	 *
	 * @param string $key Option key.
	 * @param mixed  $default Fallback value.
	 * @return mixed
	 */
	public function get( string $key, mixed $default = null ): mixed {
		$options = $this->get_all();

		return $options[ $key ] ?? ( $default ?? ( $this->defaults[ $key ] ?? null ) );
	}

	/**
	 * Get all options merged with defaults.
	 *
	 * @return array<string, mixed>
	 */
	public function get_all(): array {
		$stored = get_option( self::OPTION_NAME, [] );

		if ( ! is_array( $stored ) ) {
			$stored = [];
		}

		return array_merge( $this->defaults, $stored );
	}
}
