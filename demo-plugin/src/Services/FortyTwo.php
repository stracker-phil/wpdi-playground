<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

class FortyTwo extends Randomizer {

	public function between( int $min, int $max ): int {
		return 42;
	}
}
