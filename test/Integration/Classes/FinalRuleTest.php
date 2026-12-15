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

namespace Ergebnis\PHPStan\Rules\Test\Integration\Classes;

use Ergebnis\PHPStan\Rules\Analyzer;
use Ergebnis\PHPStan\Rules\Classes;
use Ergebnis\PHPStan\Rules\Test;
use PHPStan\Rules;
use PHPStan\Testing;

/**
 * @covers \Ergebnis\PHPStan\Rules\Analyzer
 * @covers \Ergebnis\PHPStan\Rules\Classes\FinalRule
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
 * @extends Testing\RuleTestCase<Classes\FinalRule>
 */
final class FinalRuleTest extends Testing\RuleTestCase
{
    use Test\Util\ErrorTip;
    use Test\Util\Helper;
    private bool $allowAbstractClasses;

    /**
     * @var list<class-string>
     */
    private array $classesNotRequiredToBeAbstractOrFinal;
    private bool $ignoreDoctrineEntities = true;

    public function testFinalRule(): void
    {
        $this->allowAbstractClasses = false;
        $this->classesNotRequiredToBeAbstractOrFinal = [];

        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Classes/FinalRule'),
            [
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\AbstractClass::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedDoctrineOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ExampleClass::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityListenersAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
            ],
        );
    }

    public function testFinalRuleWithAllowAbstractClasses(): void
    {
        $this->allowAbstractClasses = true;
        $this->classesNotRequiredToBeAbstractOrFinal = [];

        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Classes/FinalRule'),
            [
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedDoctrineOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ExampleClass::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityListenersAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
            ],
        );
    }

    public function testFinalRuleWithClassesNotRequiredToBeAbstractOrFinal(): void
    {
        $this->allowAbstractClasses = false;
        $this->classesNotRequiredToBeAbstractOrFinal = [
            Test\Fixture\Classes\FinalRule\ExampleClass::class,
        ];

        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Classes/FinalRule'),
            [
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\AbstractClass::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedDoctrineOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is not final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityListenersAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
            ],
        );
    }

    public function testFinalRuleWithIgnoreDoctrineEntitiesSetToFalse(): void
    {
        $this->allowAbstractClasses = true;
        $this->classesNotRequiredToBeAbstractOrFinal = [];
        $this->ignoreDoctrineEntities = false;

        $this->analyse(
            self::phpFilesIn(__DIR__ . '/../../Fixture/Classes/FinalRule'),
            [
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithQualifiedDoctrineOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedDoctrineOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithUnqualifiedOrmMappingEntityAttribute::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ExampleClass::class,
                    ),
                    7,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmMappingEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInInlineDocBlock::class,
                    ),
                    8,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithAliasedOrmEntityAttribute::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithQualifiedEntityAttribute::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithQualifiedMappingEntityAttribute::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithQualifiedOrmMappingEntityAttribute::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmMappingEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithoutOrmEntityAnnotationInMultilineDocBlock::class,
                    ),
                    12,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithMappedSuperclassAttribute::class,
                    ),
                    9,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityListenersAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmMappedSuperclassAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithDoctrineOrmMappingEntityAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithDoctrineOrmMappingMappedSuperclassAnnotationInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
                [
                    \sprintf(
                        'Class %s is neither abstract nor final.',
                        Test\Fixture\Classes\FinalRule\ClassWithOrmEntityAnnotationWithArgumentsInMultilineDocBlock::class,
                    ),
                    10,
                    $this->errorTip(),
                ],
            ],
        );
    }

    protected function getRule(): Rules\Rule
    {
        return new Classes\FinalRule(
            new Analyzer(),
            self::createReflectionProvider(),
            $this->allowAbstractClasses,
            $this->classesNotRequiredToBeAbstractOrFinal,
            $this->ignoreDoctrineEntities,
        );
    }
}
