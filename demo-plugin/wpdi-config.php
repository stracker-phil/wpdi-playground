<?php

use WpdiDemo\Interfaces\RandomizerInterface;
use WpdiDemo\Interfaces\RegistryBase;
use WpdiDemo\Services\Randomizer;
use WpdiDemo\Services\FortyTwo;
use WpdiDemo\Services\ClassRegistry;
use WpdiDemo\Services\CityRegistry;

return [
	RandomizerInterface::class => [
		'$randomizer' => Randomizer::class,
		'$forty_two'  => FortyTwo::class,
	],
	RegistryBase::class => [
		'$class_registry' => ClassRegistry::class,
		'$city_registry'  => CityRegistry::class,
	],
];
