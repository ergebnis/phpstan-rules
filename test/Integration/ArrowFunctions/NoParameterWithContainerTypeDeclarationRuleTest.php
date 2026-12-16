<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpstan-rules
 */

namespace Ergebnis\PHPStan\Rules\Test\Integration\ArrowFunctions;

use Ergebnis\PHPStan\Rules\Analyzer;
use Ergebnis\PHPStan\Rules\ArrowFunctions;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;
use Psr\Container;

/**
 * @covers \Ergebnis\PHPStan\Rules\Analyzer
 * @covers \Ergebnis\PHPStan\Rules\ArrowFunctions\NoParameterWithContainerTypeDeclarationRule
 *
 * @uses \Ergebnis\PHPStan\Rules\Documentation\CodeSample
 * @uses \Ergebnis\PHPStan\Rules\Documentation\CodeSampleList
 * @uses \Ergebnis\PHPStan\Rules\Documentation\ConfigurationKey
 * @uses \Ergebnis\PHPStan\Rules\Documentation\Description
 * @uses \Ergebnis\PHPStan\Rules\Documentation\ErrorTip
 * @uses \Ergebnis\PHPStan\Rules\Documentation\Parameter
 * @uses \Ergebnis\PHPStan\Rules\Documentation\ParameterExample
 * @uses \Ergebnis\PHPStan\Rules\Documentation\ParameterList
 * @uses \Ergebnis\PHPStan\Rules\Documentation\ParameterName
 * @uses \Ergebnis\PHPStan\Rules\Documentation\Rationale
 * @uses \Ergebnis\PHPStan\Rules\Documentation\Reference
 * @uses \Ergebnis\PHPStan\Rules\Documentation\RuleDefinition
 * @uses \Ergebnis\PHPStan\Rules\Documentation\Tip
 * @uses \Ergebnis\PHPStan\Rules\ErrorIdentifier
 *
 * @extends Testing\RuleTestCase<ArrowFunctions\NoParameterWithContainerTypeDeclarationRule>
 */
final class NoParameterWithContainerTypeDeclarationRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;

    public function testNoParameterWithContainerTypeDeclarationRule(): void
    {
        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/ArrowFunctions/NoParameterWithContainerTypeDeclarationRule'),
            [
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    13,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    15,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    17,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Test\Fixture\ArrowFunctions\NoParameterWithContainerTypeDeclarationRule\InterfaceExtendingContainerInterface::class,
                    ),
                    19,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    25,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    28,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Arrow function has parameter $container with a type declaration of %s, but containers should not be injected.',
                        Container\ContainerInterface::class,
                    ),
                    30,
                    $this->errorTip(),
                ],
            ],
        );
    }

    protected function getRule(): Rules\Rule
    {
        return new ArrowFunctions\NoParameterWithContainerTypeDeclarationRule(
            new Analyzer(),
            self::createReflectionProvider(),
            [
                Container\ContainerInterface::class,
            ],
        );
    }
}
