<?php

declare( strict_types = 1 );

namespace WpdiDemo\Interfaces;

abstract class RegistryBase {
	abstract public function roll(): array;
}
