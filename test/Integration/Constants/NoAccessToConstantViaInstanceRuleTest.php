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

namespace Ergebnis\PHPStan\Rules\Test\Integration\Constants;

use Ergebnis\PHPStan\Rules\Constants;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;

/**
 * @covers \Ergebnis\PHPStan\Rules\Constants\NoAccessToConstantViaInstanceRule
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
 * @extends Testing\RuleTestCase<Constants\NoAccessToConstantViaInstanceRule>
 */
final class NoAccessToConstantViaInstanceRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;

    public function testNoAccessToConstantViaInstanceRule(): void
    {
        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Constants/NoAccessToConstantViaInstanceRule'),
            [
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    7,
                    $this->errorTip(),
                ],
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    9,
                    $this->errorTip(),
                ],
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    12,
                    $this->errorTip(),
                ],
                [
                    'Constant QUX should be accessed via class name, not via instance.',
                    12,
                    $this->errorTip(),
                ],
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    13,
                    $this->errorTip(),
                ],
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    14,
                    $this->errorTip(),
                ],
                [
                    'Constant BAZ should be accessed via class name, not via instance.',
                    15,
                    $this->errorTip(),
                ],
            ],
        );
    }

    protected function getRule(): Rules\Rule
    {
        return new Constants\NoAccessToConstantViaInstanceRule(self::createReflectionProvider());
    }
}
