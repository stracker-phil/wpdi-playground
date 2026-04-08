<?php

declare( strict_types = 1 );

namespace WpdiDemo;

use WPDI\Scope;
use WPDI\Resolver;
use WPDI\Exceptions\Container_Exception;

use WpdiDemo\Commands\CensusCommand;
use WpdiDemo\Endpoint\CensusEndpoint;

class DemoApp extends Scope {
	/**
	 * @throws Container_Exception
	 */
	protected function bootstrap( Resolver $resolver ): void {
		if ( defined( 'WP_CLI' ) && \WP_CLI ) {
			$resolver->get( CensusCommand::class )->register();
		}

		add_action(
			'rest_api_init',
			static fn() => $resolver->get( CensusEndpoint::class )->register()
		);
	}
}
