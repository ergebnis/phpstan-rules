<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpstan-rules
 */

use PHPStan\PhpDocParser;
use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The rules refer to classes from these packages, but do not require them.
    ->ignoreErrorsOnPackages(
        [
            'codeception/codeception',
            'doctrine/orm',
            'phpunit/phpunit',
        ],
        [
            ComposerDependencyAnalyser\Config\ErrorType::DEV_DEPENDENCY_IN_PROD,
        ],
    )
    // The rules refer to a class from this package, but do not require it.
    ->ignoreErrorsOnPackage(
        'codeception/phpunit-wrapper',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    )
    // The package is provided by phpstan/phpstan.
    ->ignoreErrorsOnPackage(
        'nikic/php-parser',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    )
    // The class is provided by the PHAR of phpstan/phpstan.
    ->ignoreUnknownClasses([
        PhpDocParser\Ast\PhpDoc\PhpDocTagNode::class,
    ])
    // The attributes are available from phpunit/phpunit 10 on only.
    ->ignoreUnknownClasses([
        'PHPUnit\Framework\Attributes\After',
        'PHPUnit\Framework\Attributes\Before',
        'PHPUnit\Framework\Attributes\PostCondition',
        'PHPUnit\Framework\Attributes\PreCondition',
    ]);
