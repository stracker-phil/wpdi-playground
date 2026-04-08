<?php

declare( strict_types = 1 );

namespace WpdiDemo\Interfaces;

interface RandomizerInterface {
	/**
	 * Pick a random element from an array.
	 */
	public function pick( array $items ): mixed;

	/**
	 * Pick a random key from a weighted map (key => weight).
	 */
	public function weighted( array $weights ): string;

	/**
	 * Return a random integer between $min and $max (inclusive).
	 */
	public function between( int $min, int $max ): int;
}
