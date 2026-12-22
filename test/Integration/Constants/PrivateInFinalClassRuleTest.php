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
use Ergebnis\PHPStan\Rules\ParentClassAccessAnalyzer;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;

/**
 * @covers \Ergebnis\PHPStan\Rules\Constants\PrivateInFinalClassRule
 * @covers \Ergebnis\PHPStan\Rules\ParentClassAccessAnalyzer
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
 * @extends Testing\RuleTestCase<Constants\PrivateInFinalClassRule>
 */
final class PrivateInFinalClassRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;

    public function testPrivateInFinalClassRule(): void
    {
        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Constants/PrivateInFinalClassRule'),
            [
                [
                    'Constant Ergebnis\\PHPStan\\Rules\\Test\\Fixture\\Constants\\PrivateInFinalClassRule\\EnumWithProtectedConstant::CONSTANT is protected, but since the containing class is final, it can be private.',
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstant::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::OTHER_CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantExtendingClassWithoutConstant::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantExtendingClassWithSamePrivateConstant::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::FIRST_CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstants::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::SECOND_CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstants::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::FIRST_CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsInSingleStatement::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::SECOND_CONSTANT is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsInSingleStatement::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT_ACCESSED_ON_SELF is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    13,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT_NOT_ACCESSED is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    14,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT_ACCESSED_IN_ANONYMOUS_CLASS is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    16,
                    $this->errorTip(),
                ],
                [
                    'Constant CONSTANT in anonymous class is protected, but since the containing class is final, it can be private.',
                    8,
                    $this->errorTip(),
                ],
            ],
        );
    }

    public function testPrivateInFinalClassRuleWhenParentClassIsNotAnalyzed(): void
    {
        $this->analyse(
            [
                __DIR__ . '/../../Fixture/Constants/PrivateInFinalClassRule/FinalClassWithProtectedConstantsExtendingClassAccessingConstants.php',
            ],
            [
                [
                    \sprintf(
                        'Constant %s::CONSTANT_ACCESSED_ON_SELF is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    13,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT_NOT_ACCESSED is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    14,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Constant %s::CONSTANT_ACCESSED_IN_ANONYMOUS_CLASS is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Constants\PrivateInFinalClassRule\FinalClassWithProtectedConstantsExtendingClassAccessingConstants::class,
                    ),
                    16,
                    $this->errorTip(),
                ],
            ],
        );
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__ . '/../../../rules.neon',
        ];
    }

    protected function getRule(): Rules\Rule
    {
        return new Constants\PrivateInFinalClassRule(self::getContainer()->getByType(ParentClassAccessAnalyzer::class));
    }
}
