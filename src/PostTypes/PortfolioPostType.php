<?php
/**
 * Portfolio Custom Post Type registration.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\PostTypes;

use WPEnterpriseTheme\Contracts\HookableInterface;

/**
 * Registers the Portfolio CPT and its taxonomies.
 */
final class PortfolioPostType implements HookableInterface {

	public const POST_TYPE   = 'wpe_portfolio';
	public const TAXONOMY    = 'wpe_portfolio_category';
	public const META_CLIENT = '_wpe_portfolio_client';
	public const META_URL    = '_wpe_portfolio_url';

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'init', [ $this, 'register_post_type' ] );
		add_action( 'init', [ $this, 'register_taxonomy' ] );
		add_action( 'add_meta_boxes', [ $this, 'add_meta_boxes' ] );
		add_action( 'save_post_' . self::POST_TYPE, [ $this, 'save_meta' ], 10, 2 );
	}

	/**
	 * Register the portfolio post type.
	 */
	public function register_post_type(): void {
		$labels = [
			'name'                  => esc_html__( 'Portfolio', 'wp-enterprise-theme-starter' ),
			'singular_name'         => esc_html__( 'Portfolio Item', 'wp-enterprise-theme-starter' ),
			'menu_name'             => esc_html__( 'Portfolio', 'wp-enterprise-theme-starter' ),
			'add_new'               => esc_html__( 'Add New', 'wp-enterprise-theme-starter' ),
			'add_new_item'          => esc_html__( 'Add New Portfolio Item', 'wp-enterprise-theme-starter' ),
			'edit_item'             => esc_html__( 'Edit Portfolio Item', 'wp-enterprise-theme-starter' ),
			'new_item'              => esc_html__( 'New Portfolio Item', 'wp-enterprise-theme-starter' ),
			'view_item'             => esc_html__( 'View Portfolio Item', 'wp-enterprise-theme-starter' ),
			'search_items'          => esc_html__( 'Search Portfolio', 'wp-enterprise-theme-starter' ),
			'not_found'             => esc_html__( 'No portfolio items found.', 'wp-enterprise-theme-starter' ),
			'not_found_in_trash'    => esc_html__( 'No portfolio items found in Trash.', 'wp-enterprise-theme-starter' ),
			'all_items'             => esc_html__( 'All Portfolio Items', 'wp-enterprise-theme-starter' ),
			'featured_image'        => esc_html__( 'Portfolio Image', 'wp-enterprise-theme-starter' ),
			'set_featured_image'    => esc_html__( 'Set portfolio image', 'wp-enterprise-theme-starter' ),
			'remove_featured_image' => esc_html__( 'Remove portfolio image', 'wp-enterprise-theme-starter' ),
		];

		register_post_type( self::POST_TYPE, [
			'labels'              => $labels,
			'public'              => true,
			'has_archive'         => true,
			'rewrite'             => [ 'slug' => 'portfolio' ],
			'menu_icon'           => 'dashicons-portfolio',
			'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
			'show_in_rest'        => true,
			'rest_base'           => 'portfolio',
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		] );
	}

	/**
	 * Register portfolio category taxonomy.
	 */
	public function register_taxonomy(): void {
		$labels = [
			'name'          => esc_html__( 'Portfolio Categories', 'wp-enterprise-theme-starter' ),
			'singular_name' => esc_html__( 'Portfolio Category', 'wp-enterprise-theme-starter' ),
		];

		register_taxonomy( self::TAXONOMY, self::POST_TYPE, [
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => [ 'slug' => 'portfolio-category' ],
		] );
	}

	/**
	 * Add meta boxes for portfolio details.
	 */
	public function add_meta_boxes(): void {
		add_meta_box(
			'wpe_portfolio_details',
			esc_html__( 'Project Details', 'wp-enterprise-theme-starter' ),
			[ $this, 'render_meta_box' ],
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render portfolio meta box.
	 *
	 * @param \WP_Post $post Current post.
	 */
	public function render_meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'wpe_portfolio_meta', 'wpe_portfolio_meta_nonce' );

		$client = get_post_meta( $post->ID, self::META_CLIENT, true );
		$url    = get_post_meta( $post->ID, self::META_URL, true );
		?>
		<p>
			<label for="wpe_portfolio_client">
				<strong><?php esc_html_e( 'Client Name', 'wp-enterprise-theme-starter' ); ?></strong>
			</label><br />
			<input
				type="text"
				id="wpe_portfolio_client"
				name="wpe_portfolio_client"
				value="<?php echo esc_attr( (string) $client ); ?>"
				class="widefat"
			/>
		</p>
		<p>
			<label for="wpe_portfolio_url">
				<strong><?php esc_html_e( 'Project URL', 'wp-enterprise-theme-starter' ); ?></strong>
			</label><br />
			<input
				type="url"
				id="wpe_portfolio_url"
				name="wpe_portfolio_url"
				value="<?php echo esc_url( (string) $url ); ?>"
				class="widefat"
			/>
		</p>
		<?php
	}

	/**
	 * Save portfolio meta data.
	 *
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post object.
	 */
	public function save_meta( int $post_id, \WP_Post $post ): void {
		if ( ! isset( $_POST['wpe_portfolio_meta_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['wpe_portfolio_meta_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'wpe_portfolio_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( isset( $_POST['wpe_portfolio_client'] ) ) {
			update_post_meta(
				$post_id,
				self::META_CLIENT,
				sanitize_text_field( wp_unslash( $_POST['wpe_portfolio_client'] ) )
			);
		}

		if ( isset( $_POST['wpe_portfolio_url'] ) ) {
			update_post_meta(
				$post_id,
				self::META_URL,
				esc_url_raw( wp_unslash( $_POST['wpe_portfolio_url'] ) )
			);
		}
	}
}
