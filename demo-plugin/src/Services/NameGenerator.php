<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

use WpdiDemo\Interfaces\RandomizerInterface;

/**
 * Generates city-appropriate surnames.
 * Autowired — depends on RandomizerInterface (singleton via config).
 */
class NameGenerator {
	private array $surnames = [
		'Paris'  => [
			'Dubois',
			'Lefebvre',
			'Moreau',
			'Dupont',
			'Martin',
			'Bernard',
			'Thomas',
			'Richard',
			'Petit',
			'Rousseau',
			'Laurent',
			'Simon',
			'Michel',
			'Robert',
			'Girard',
			'Blanc',
			'Mercier',
			'Boyer',
			'Fontaine',
			'Garnier',
		],
		'London' => [
			'Smith',
			'Jones',
			'Williams',
			'Brown',
			'Taylor',
			'Davies',
			'Evans',
			'Wilson',
			'Roberts',
			'Walker',
			'White',
			'Turner',
			'Moore',
			'Hill',
			'Wood',
			'Cooper',
			'Bell',
			'Ward',
			'Brooks',
			'Fletcher',
		],
	];

	public function __construct( private readonly RandomizerInterface $randomizer ) {
	}

	public function surname( string $city ): string {
		return $this->randomizer->pick( $this->surnames[ $city ] );
	}
}
