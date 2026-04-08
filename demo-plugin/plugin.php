<?php

/**
 * Plugin Name:  WPDI Playground
 * Description:  Demo plugin for the WPDI dependency injection library.
 * Version:      1.0.0
 * Requires PHP: 8.1
 */

declare( strict_types = 1 );

use WpdiDemo\DemoApp;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/vendor/autoload.php';

DemoApp::boot( __FILE__ );
