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

namespace Ergebnis\PHPStan\Rules\Test\Integration\Properties;

use Ergebnis\PHPStan\Rules\ParentClassAccessAnalyzer;
use Ergebnis\PHPStan\Rules\Properties;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;

/**
 * @covers \Ergebnis\PHPStan\Rules\ParentClassAccessAnalyzer
 * @covers \Ergebnis\PHPStan\Rules\Properties\PrivateInFinalClassRule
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
 * @extends Testing\RuleTestCase<Properties\PrivateInFinalClassRule>
 */
final class PrivateInFinalClassRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;

    public function testPrivateInFinalClassRule(): void
    {
        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Properties/PrivateInFinalClassRule'),
            [
                [
                    \sprintf(
                        'Property %s::$property is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPromotedProperty::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$firstProperty is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesInSingleStatement::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$secondProperty is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesInSingleStatement::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$property is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedProperty::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$property is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertyExtendingClassWithSamePrivateProperty::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$otherProperty is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertyExtendingClassWithoutProperty::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$property is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedStaticProperty::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$propertyAccessedOnSelf is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    14,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$privatePropertyAccessedOnInstance is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    15,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$propertyNotAccessed is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    16,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$propertyAccessedInAnonymousClass is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    19,
                    $this->errorTip(),
                ],
                [
                    'Property $property in anonymous class is protected, but since the containing class is final, it can be private.',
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
                __DIR__ . '/../../Fixture/Properties/PrivateInFinalClassRule/FinalClassWithProtectedPropertiesExtendingClassAccessingProperties.php',
            ],
            [
                [
                    \sprintf(
                        'Property %s::$propertyAccessedOnSelf is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    14,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$privatePropertyAccessedOnInstance is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    15,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$propertyNotAccessed is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    16,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Property %s::$propertyAccessedInAnonymousClass is protected, but since the containing class is final, it can be private.',
                        Test\Fixture\Properties\PrivateInFinalClassRule\FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::class,
                    ),
                    19,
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
        return new Properties\PrivateInFinalClassRule(self::getContainer()->getByType(ParentClassAccessAnalyzer::class));
    }
}
