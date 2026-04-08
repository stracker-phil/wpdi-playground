<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

use WpdiDemo\Interfaces\RandomizerInterface;

/**
 * Rolls life events, cause of death, and life expectancy.
 * Autowired — depends on RandomizerInterface (singleton via config).
 */
class FateEngine {
	private array $events = [
		'poor'    => [
			'Lost two fingers. Bread-related.',
			'Conscripted briefly. Returned with fewer opinions.',
			'Witnessed the storming of the Bastille. Mostly by accident.',
			'Dog bit off part of an ear. The dog had strong political views.',
			'Fell into the Seine. Came out no worse than before.',
			'Argued with a horse. The horse won.',
			'Tax collector visited three times in one month.',
			'Survived a bread riot. Had started it, actually.',
			'Briefly mistaken for someone important. Mistake quickly corrected.',
			'Developed strong opinions about grain prices. Shared them.',
			'Robbed twice. Both times on a Tuesday.',
			'Crossed paths with a philosopher. Left more confused.',
			'Briefly imprisoned. No one is sure what for. Including them.',
			'Apprenticed to a master who vanished. Became accidental master.',
			'Employed as a spy. Spied on nothing of consequence.',
			'The church noticed their absence. The church was ignored.',
		],
		'middle'  => [
			'Invested in a canal scheme. Canal unfinished. Spirits dampened.',
			'Lent money to a count. Count fled. Money fled with him.',
			'Attended a salon. Left with different opinions than entered.',
			'Business seized "temporarily." Temporarily lasted eleven years.',
			'Wrote a pamphlet. Pamphlet was popular. Pamphlet was problematic.',
			'Had tea with someone important. Later unclear if important.',
			'Appointed to a committee. Committee achieved nothing. Promptly.',
			'Cousin became a revolutionary. Awkward at family gatherings.',
			'Managed to profit from both the old regime and the new one.',
			'Developed strong opinions about the revolution. Kept them private.',
		],
		'wealthy' => [
			'Lost the estate at cards. Won it back. Lost it again.',
			'Emigrated to England. Found it disappointing. Returned anyway.',
			'Portrait painted. Painter fled before finishing. Portrait remains awkward.',
			'Title disputed by a cousin. Cousin had lawyers. Had pride.',
			'Hosted a dinner on July 14th, 1789. Guests arrived very late.',
			'Attempted to flee. Was recognized. Recognized a mistake.',
			'Donated generously to the revolution to appear sympathetic.',
			'Met Robespierre once. Preferred not to repeat the experience.',
		],
	];

	private array $death_causes = [
		'Destitute'       => [
			'Starvation, probably',
			'Exposure',
			'Fever, undiagnosed',
			'Crushed underfoot',
		],
		'Laborer'         => [
			'Occupational incident',
			'Fever',
			'Crushed by heavy object',
			'Fell from a height',
		],
		'Artisan'         => [
			'Fever, probably',
			'Workshop accident',
			'Lung ailment',
			'Infected wound',
		],
		'Petit Bourgeois' => [
			'Fever',
			'Business-related stress',
			'Humors, per the physician',
			'Bad fish',
		],
		'Merchant'        => [ 'Apoplexy', 'Fever', 'Heart, reportedly', 'Overwork' ],
		'Bourgeois'       => [
			'Gout complications',
			'Apoplexy',
			'Respectable fever',
			'Dueling injury',
		],
		'Nobility'        => [
			'Dueling injury, belated',
			'Excess, general',
			'The Revolution',
			'Mysterious circumstances',
		],
	];

	private array $life_ranges = [
		'Destitute'       => [ 25, 38 ],
		'Laborer'         => [ 30, 42 ],
		'Artisan'         => [ 35, 47 ],
		'Petit Bourgeois' => [ 40, 52 ],
		'Merchant'        => [ 43, 57 ],
		'Bourgeois'       => [ 47, 62 ],
		'Nobility'        => [ 45, 65 ],
	];

	//private RandomizerInterface $forty_two;

	public function __construct( private readonly RandomizerInterface $randomizer ) {
		//$this->forty_two = $this->randomizer;
	}

	/**
	 * Return two distinct random events for the given social tier.
	 */
	public function events( string $tier ): array {
		$pool      = $this->events[ $tier ];
		$first_idx = array_rand( $pool );

		do {
			$second_idx = array_rand( $pool );
		} while ( $second_idx === $first_idx && count( $pool ) > 1 );

		return [ $pool[ $first_idx ], $pool[ $second_idx ] ];
	}

	public function death_cause( string $class ): string {
		return $this->forty_two->pick( $this->death_causes[ $class ] );
	}

	public function life_expectancy( string $class, string $city ): int {
		[ $min, $max ] = $this->life_ranges[ $class ];
		$years = $this->forty_two->between( $min, $max );

		// London's coal smoke and fog shave a few years off.
		return 'London' === $city ? max( $min, $years - 3 ) : $years;
	}
}
