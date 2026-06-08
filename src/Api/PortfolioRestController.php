<?php
/**
 * Custom REST API controller for portfolio items.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

namespace WPEnterpriseTheme\Api;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;
use WPEnterpriseTheme\Contracts\HookableInterface;
use WPEnterpriseTheme\PostTypes\PortfolioPostType;

/**
 * Registers custom REST endpoints under wpe/v1 namespace.
 */
final class PortfolioRestController implements HookableInterface {

	private const NAMESPACE = 'wpe/v1';
	private const ROUTE     = '/portfolio';

	/**
	 * Register REST routes.
	 */
	public function register(): void {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
	}

	/**
	 * Register portfolio REST routes.
	 */
	public function register_routes(): void {
		register_rest_route( self::NAMESPACE, self::ROUTE, [
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_items' ],
				'permission_callback' => '__return_true',
				'args'                => [
					'per_page' => [
						'type'              => 'integer',
						'default'           => 6,
						'sanitize_callback' => 'absint',
						'validate_callback' => fn( $v ) => $v >= 1 && $v <= 50,
					],
					'category' => [
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					],
				],
			],
		] );

		register_rest_route( self::NAMESPACE, self::ROUTE . '/(?P<id>\d+)', [
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_item' ],
				'permission_callback' => '__return_true',
				'args'                => [
					'id' => [
						'type'              => 'integer',
						'sanitize_callback' => 'absint',
					],
				],
			],
		] );
	}

	/**
	 * Get portfolio items collection.
	 *
	 * @param WP_REST_Request $request Request object.
	 */
	public function get_items( WP_REST_Request $request ): WP_REST_Response {
		$per_page = (int) $request->get_param( 'per_page' );
		$category = $request->get_param( 'category' );

		$args = [
			'post_type'      => PortfolioPostType::POST_TYPE,
			'posts_per_page' => $per_page,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		];

		if ( ! empty( $category ) ) {
			$args['tax_query'] = [
				[
					'taxonomy' => PortfolioPostType::TAXONOMY,
					'field'    => 'slug',
					'terms'    => $category,
				],
			];
		}

		$query = new \WP_Query( $args );
		$items = [];

		foreach ( $query->posts as $post ) {
			$items[] = $this->prepare_item( $post );
		}

		$response = new WP_REST_Response( $items, 200 );
		$response->header( 'X-WP-Total', (string) $query->found_posts );

		return $response;
	}

	/**
	 * Get a single portfolio item.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( WP_REST_Request $request ): WP_REST_Response|WP_Error {
		$post_id = (int) $request->get_param( 'id' );
		$post    = get_post( $post_id );

		if ( ! $post || PortfolioPostType::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status ) {
			return new WP_Error(
				'wpe_not_found',
				esc_html__( 'Portfolio item not found.', 'wp-enterprise-theme-starter' ),
				[ 'status' => 404 ]
			);
		}

		return new WP_REST_Response( $this->prepare_item( $post ), 200 );
	}

	/**
	 * Prepare portfolio item for API response.
	 *
	 * @param \WP_Post $post Post object.
	 * @return array<string, mixed>
	 */
	private function prepare_item( \WP_Post $post ): array {
		$thumbnail_id = get_post_thumbnail_id( $post->ID );
		$categories   = get_the_terms( $post->ID, PortfolioPostType::TAXONOMY );

		return [
			'id'          => $post->ID,
			'title'       => get_the_title( $post ),
			'excerpt'     => get_the_excerpt( $post ),
			'content'     => apply_filters( 'the_content', $post->post_content ),
			'permalink'   => get_permalink( $post ),
			'date'        => get_the_date( 'c', $post ),
			'client'      => get_post_meta( $post->ID, PortfolioPostType::META_CLIENT, true ),
			'project_url' => get_post_meta( $post->ID, PortfolioPostType::META_URL, true ),
			'thumbnail'   => $thumbnail_id ? [
				'id'  => $thumbnail_id,
				'url' => get_the_post_thumbnail_url( $post, 'wpe-portfolio-card' ),
				'alt' => get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ),
			] : null,
			'categories'  => is_array( $categories ) ? array_map(
				static fn( $term ) => [
					'id'   => $term->term_id,
					'name' => $term->name,
					'slug' => $term->slug,
				],
				$categories
			) : [],
		];
	}
}
