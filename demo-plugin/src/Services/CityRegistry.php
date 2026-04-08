<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

use WpdiDemo\Interfaces\RandomizerInterface;
use WpdiDemo\Interfaces\RegistryBase;

/**
 * Provides city and district data.
 * Autowired — depends on RandomizerInterface (singleton via config).
 */
class CityRegistry extends RegistryBase {
	private array $districts = [
		'Paris'  => [
			'Le Marais',
			'Montmartre',
			'Saint-Germain',
			'Faubourg Saint-Antoine',
			'Les Halles',
			'Ile de la Cite',
			'Belleville',
			'Bastille',
			'Chatelet',
			'Pigalle',
		],
		'London' => [
			'Whitechapel',
			'Covent Garden',
			'Southwark',
			'Bloomsbury',
			'Cheapside',
			'Aldgate',
			'Shoreditch',
			'Clerkenwell',
			'Seven Dials',
			'Bermondsey',
		],
	];

	public function __construct( private readonly RandomizerInterface $randomizer ) {
	}

	public function roll(): array {
		$city     = $this->randomizer->pick( array_keys( $this->districts ) );
		$district = $this->randomizer->pick( $this->districts[ $city ] );

		return [ 'city' => $city, 'district' => $district ];
	}
}
