<?php

declare( strict_types = 1 );

namespace WpdiDemo\Commands;

use WpdiDemo\Services\CharacterFactory;
use WpdiDemo\Services\Formatter;

/**
 * Orchestrates a single census run for the CLI command.
 * Depends on CharacterFactory (deep chain) and Formatter (no deps).
 * Autowired by WPDI — no explicit binding needed.
 */
class Runner {
	public function __construct(
		private readonly CharacterFactory $factory,
		private readonly Formatter $formatter,
	) {
	}

	public function run( ?string $provided_name ): void {
		echo $this->formatter->header();

		$first_name = $provided_name ?? $this->prompt();

		echo "\n\n  Rolling the dice of fate...\n";

		$record_number = rand( 1000, 9999 );
		$character     = $this->factory->create( $first_name );

		echo $this->formatter->record( $character, $record_number );
		echo $this->formatter->closing( $character['class'] );
	}

	private function prompt(): string {
		echo "\n  Your name, citizen? > ";
		$name = trim( (string) fgets( STDIN ) );

		return $name !== '' ? $name : 'Citizen';
	}
}
