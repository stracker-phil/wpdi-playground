<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

use WpdiDemo\Interfaces\RandomizerInterface;
use WpdiDemo\Interfaces\RegistryBase;

/**
 * Rolls social class and occupation.
 * 70% poor, 25% middle, 5% wealthy — historically accurate (more or less).
 * Autowired — depends on RandomizerInterface (singleton via config).
 */
class ClassRegistry extends RegistryBase {
	private array $classes = [
		'Destitute'       => [ 'weight' => 20, 'tier' => 'poor', 'income' => 'None to speak of' ],
		'Laborer'         => [ 'weight' => 25, 'tier' => 'poor', 'income' => 'Barely surviving' ],
		'Artisan'         => [ 'weight' => 20, 'tier' => 'poor', 'income' => 'Barely adequate' ],
		'Petit Bourgeois' => [ 'weight' => 15, 'tier' => 'middle', 'income' => 'Adequate, mostly' ],
		'Merchant'        => [ 'weight' => 10, 'tier' => 'middle', 'income' => 'Comfortable' ],
		'Bourgeois'       => [ 'weight' => 7, 'tier' => 'wealthy', 'income' => 'Prosperous' ],
		'Nobility'        => [
			'weight' => 3,
			'tier'   => 'wealthy',
			'income' => 'Formerly considerable',
		],
	];

	private array $occupations = [
		'Destitute'       => [
			'Beggar',
			'Rag Picker',
			'Night Soil Collector',
			'Street Sweeper',
			'Chimney Sweep',
		],
		'Laborer'         => [
			'Porter',
			'Dockworker',
			'Tanner',
			'Washerwoman',
			'Hod Carrier',
			'Coal Heaver',
		],
		'Artisan'         => [
			'Cobbler',
			'Blacksmith',
			'Weaver',
			'Candlemaker',
			'Baker',
			'Glassblower',
			'Cooper',
		],
		'Petit Bourgeois' => [
			'Shopkeeper',
			'Innkeeper',
			"Notary's Clerk",
			"Apothecary's Assistant",
			'Schoolmaster',
		],
		'Merchant'        => [ 'Cloth Merchant', 'Wine Merchant', 'Bookseller', 'Grain Merchant' ],
		'Bourgeois'       => [ 'Lawyer', 'Physician', 'Magistrate', 'Tax Collector' ],
		'Nobility'        => [ 'Marquis', 'Comte', 'Baron', 'Vicomte', 'Lord', 'Earl', 'Baronet' ],
	];

	public function __construct( private readonly RandomizerInterface $randomizer ) {
	}

	public function roll(): array {
		$weights    = array_map( static fn( $c ) => $c['weight'], $this->classes );
		$class_name = $this->randomizer->weighted( $weights );
		$class      = $this->classes[ $class_name ];
		$occupation = $this->randomizer->pick( $this->occupations[ $class_name ] );

		return [
			'class'      => $class_name,
			'tier'       => $class['tier'],
			'occupation' => $occupation,
			'income'     => $class['income'],
		];
	}
}
