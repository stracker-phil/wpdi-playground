<?php

declare( strict_types = 1 );

namespace WpdiDemo\Services;

/**
 * Renders census output as a box-drawn card.
 * No dependencies — pure presentation logic.
 */
class Formatter {
	// Inner content width in display characters (between ║ borders).
	private const W = 68;

	private array $closing_lines = [
		'Destitute'       => 'The revolution did not notice you. History rarely does.',
		'Laborer'         => 'You carried things. History was carried by others.',
		'Artisan'         => 'A modest life. The revolution noticed you briefly.',
		'Petit Bourgeois' => 'Comfortable enough to worry. The revolution took note.',
		'Merchant'        => 'You had opinions about taxation. Everyone had opinions.',
		'Bourgeois'       => 'You read Voltaire. You agreed with most of it.',
		'Nobility'        => 'The revolution noticed you quite a lot, actually.',
	];

	public function header(): string {
		return implode( "\n", [
			'',
			$this->top(),
			$this->centered( 'IMPERIAL CENSUS OFFICE, 1789' ),
			$this->bottom(),
		] );
	}

	public function record( array $char, int $record_number ): string {
		$lines = [
			'',
			$this->top(),
			$this->centered( "CENSUS RECORD  #{$record_number}" ),
			$this->sep(),
			$this->field( 'Name', "{$char['first_name']} {$char['surname']}" ),
			$this->field( 'City', "{$char['city']} -- {$char['district']}" ),
			$this->field( 'Class', $char['class'] ),
			$this->field( 'Trade', $char['occupation'] ),
			$this->field( 'Income', $char['income'] ),
			$this->sep( 'LIFE EVENTS' ),
		];

		foreach ( $char['events'] as $event ) {
			foreach ( $this->event_lines( $event ) as $row ) {
				$lines[] = $row;
			}
		}

		$lines[] = $this->sep();
		$lines[] = $this->field( 'Life expectancy', "{$char['years']} years", 17 );
		$lines[] = $this->field( 'Cause of death', $char['death'], 17 );
		$lines[] = $this->bottom();

		return implode( "\n", $lines );
	}

	public function closing( string $social_class ): string {
		$message = $this->closing_lines[ $social_class ] ?? 'History moved on.';

		return "\n\n  {$message}\n";
	}

	// -------------------------------------------------------------------------
	// Box primitives
	// -------------------------------------------------------------------------

	private function top(): string {
		$spacer = $this->line( '' );

		return '  ╔' . str_repeat( '═', self::W ) . "╗\n$spacer";
	}

	private function bottom(): string {
		$spacer = $this->line( '' );

		return "$spacer\n  ╚" . str_repeat( '═', self::W ) . '╝';
	}

	private function sep( string $label = '' ): string {
		if ( $label ) {
			$label_part = " {$label} ";
			$remaining  = self::W - mb_strlen( $label_part );
			$left       = (int) floor( $remaining / 2 );
			$right      = $remaining - $left;

			$line_content = str_repeat( '═', $left ) . $label_part . str_repeat( '═', $right );
		} else {
			$line_content = str_repeat( '═', self::W );
		}

		$spacer = $this->line( '' );

		return "$spacer\n  ╠" . $line_content . "╣\n$spacer";
	}

	/**
	 * Render a content line, correctly padded for any multibyte characters.
	 */
	private function line( string $content ): string {
		// str_pad uses byte length; correct for multibyte so display aligns.
		$byte_excess = strlen( $content ) - mb_strlen( $content ) - 2;
		$padded      = str_pad( $content, self::W + $byte_excess );

		return '  ║ ' . $padded . ' ║';
	}

	private function centered( string $text ): string {
		$display_len = mb_strlen( $text ) + 2;
		$total_pad   = self::W - $display_len;

		if ( $total_pad <= 0 ) {
			return $this->line( $text );
		}

		$left  = (int) floor( $total_pad / 2 );
		$right = $total_pad - $left;

		return $this->line( str_repeat( ' ', $left ) . $text . str_repeat( ' ', $right ) );
	}

	private function field( string $key, string $value, int $key_width = 12 ): string {
		return $this->line( '  ' . str_pad( $key, $key_width ) . $value );
	}

	/**
	 * Word-wrap a fate event into one or more box lines.
	 */
	private function event_lines( string $event ): array {
		$max_width = self::W - 6; // 4 = length of "  ► " or "    "
		$wrapped   = wordwrap( $event, $max_width, "\n", true );
		$parts     = explode( "\n", $wrapped );
		$rows      = [];

		foreach ( $parts as $i => $part ) {
			$prefix = 0 === $i ? '  ► ' : '    ';
			$rows[] = $this->line( $prefix . $part );
		}

		return $rows;
	}
}
