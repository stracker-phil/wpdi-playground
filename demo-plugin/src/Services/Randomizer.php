<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

use WpdiDemo\Interfaces\RandomizerInterface;

/**
 * Simple random number generator — bound as a singleton via wpdi-config.php.
 * All services that depend on RandomizerInterface share the same instance.
 */
class Randomizer implements RandomizerInterface {
	public function pick( array $items ): mixed {
		return $items[ array_rand( $items ) ];
	}

	public function weighted( array $weights ): string {
		$total      = array_sum( $weights );
		$roll       = $this->between( 1, $total );
		$cumulative = 0;

		foreach ( $weights as $item => $weight ) {
			$cumulative += $weight;
			if ( $roll <= $cumulative ) {
				return (string) $item;
			}
		}

		return (string) array_key_last( $weights );
	}

	public function between( int $min, int $max ): int {
		return rand( $min, $max );
	}
}
