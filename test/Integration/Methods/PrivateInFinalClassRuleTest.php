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

namespace Ergebnis\PHPStan\Rules\Test\Integration\Methods;

use Ergebnis\PHPStan\Rules\Methods;
use Ergebnis\PHPStan\Rules\ParentClassAccessAnalyzer;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;
use PHPStan\Type;

/**
 * @covers \Ergebnis\PHPStan\Rules\Methods\PrivateInFinalClassRule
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
 * @extends Testing\RuleTestCase<Methods\PrivateInFinalClassRule>
 */
final class PrivateInFinalClassRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;

    public function testPrivateInFinalClassRule(): void
    {
        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Methods/PrivateInFinalClassRule'),
            [
                [
                    \sprintf(
                        'Method %s::method() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethod::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::method() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodExtendingClassExtendingClassWithSamePrivateMethod::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::method() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodExtendingClassWithSamePrivateMethod::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::__construct() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedConstructorExtendingClassInstantiatingOtherClass::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::__construct() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedConstructorExtendingClassInstantiatingSelf::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::method() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodExtendingBuiltinClass::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::methodInvokedOnSelf() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    41,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::privateMethodInvokedOnInstance() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    45,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::methodNotInvoked() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    49,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::methodInvokedInAnonymousClass() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    61,
                    $this->errorTip(),
                ],
                [
                    'Method method() in anonymous class is protected, but since the containing class is final, it can be private.',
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
                __DIR__ . '/../../Fixture/Methods/PrivateInFinalClassRule/FinalClassWithProtectedMethodsExtendingClassInvokingMethods.php',
            ],
            [
                [
                    \sprintf(
                        'Method %s::methodInvokedOnSelf() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    41,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::privateMethodInvokedOnInstance() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    45,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::methodNotInvoked() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    49,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Method %s::methodInvokedInAnonymousClass() is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Methods\PrivateInFinalClassRule\FinalClassWithProtectedMethodsExtendingClassInvokingMethods::class,
                    ),
                    61,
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
        $fileTypeMapper = self::getContainer()->getByType(Type\FileTypeMapper::class);

        return new Methods\PrivateInFinalClassRule(
            $fileTypeMapper,
            self::getContainer()->getByType(ParentClassAccessAnalyzer::class),
        );
    }
}
