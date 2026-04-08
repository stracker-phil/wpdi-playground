<?php

declare( strict_types = 1 );

namespace WpdiDemo\Commands;

use WP_CLI;

/**
 * WP-CLI command: wp census
 *
 * Autowired by WPDI — depends only on Runner.
 */
class CensusCommand {
	public function __construct(
		private readonly Runner $runner,
	) {
	}

	public function register(): void {
		if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
			return;
		}

		WP_CLI::add_command( 'census', $this );
	}

	/**
	 * Generate a census record for an 1789 citizen.
	 *
	 * ## OPTIONS
	 *
	 * [--name=<name>]
	 * : The citizen's first name. Prompted interactively if omitted.
	 *
	 * ## EXAMPLES
	 *
	 *   wp census
	 *   wp census --name=Marie
	 */
	public function __invoke( array $args, array $assoc_args ): void {
		$this->runner->run( $assoc_args['name'] ?? null );
	}
}
