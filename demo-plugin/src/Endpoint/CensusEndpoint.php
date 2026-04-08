<?php

declare( strict_types = 1 );

namespace WpdiDemo\Endpoint;

use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;
use WpdiDemo\Services\CharacterFactory;

/**
 * REST endpoint for GET /wpdi-demo/v1/census.
 *
 * Owns its own route registration and request handling.
 * Autowired by WPDI — depends only on CharacterFactory.
 */
class CensusEndpoint {
	public function __construct(
		private readonly CharacterFactory $factory,
	) {
	}

	public function register(): void {
		register_rest_route(
			'wpdi-demo/v1',
			'/census',
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => $this,
				'permission_callback' => '__return_true',
				'args'                => [
					'name' => [
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
						'default'           => 'Citizen',
					],
				],
			]
		);
	}

	public function __invoke( WP_REST_Request $request ): WP_REST_Response {
		$name      = $request->get_param( 'name' );
		$character = $this->factory->create( $name );

		return new WP_REST_Response(
			[
				'record_number' => rand( 1000, 9999 ),
				'character'     => $character,
			]
		);
	}
}
