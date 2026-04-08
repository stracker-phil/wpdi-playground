<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

/**
 * Assembles a full character record from all the rolling services.
 *
 * This is the deepest node in the dependency chain:
 *   Runner -> CharacterFactory -> CityRegistry
 *                              -> ClassRegistry  -> RandomizerInterface
 *                              -> FateEngine     -> RandomizerInterface
 *                              -> NameGenerator  -> RandomizerInterface
 *
 * All three leaf services share the same Randomizer singleton — autowired automatically.
 */
class CharacterFactory {
	public function __construct(
		private readonly CityRegistry $city_registry,
		private readonly ClassRegistry $class_registry,
		private readonly FateEngine $fate_engine,
		private readonly NameGenerator $name_generator,
	) {
	}

	public function create( string $first_name ): array {
		$city_data  = $this->city_registry->roll();
		$class_data = $this->class_registry->roll();

		$surname = $this->name_generator->surname( $city_data['city'] );
		$events  = $this->fate_engine->events( $class_data['tier'] );
		$death   = $this->fate_engine->death_cause( $class_data['class'] );
		$years   = $this->fate_engine->life_expectancy( $class_data['class'], $city_data['city'] );

		return [
			'first_name' => ucwords( strtolower( trim( $first_name ) ) ),
			'surname'    => $surname,
			'city'       => $city_data['city'],
			'district'   => $city_data['district'],
			'class'      => $class_data['class'],
			'tier'       => $class_data['tier'],
			'occupation' => $class_data['occupation'],
			'income'     => $class_data['income'],
			'events'     => $events,
			'death'      => $death,
			'years'      => $years,
		];
	}
}
