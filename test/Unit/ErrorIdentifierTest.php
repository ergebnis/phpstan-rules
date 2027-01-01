<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpstan-rules
 */

namespace Ergebnis\PHPStan\Rules\Test\Unit;

use Ergebnis\PHPStan\Rules\ErrorIdentifier;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\PHPStan\Rules\ErrorIdentifier
 */
final class ErrorIdentifierTest extends Framework\TestCase
{
    public function testDeclareStrictTypesReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::declareStrictTypes();

        self::assertSame('ergebnis.declareStrictTypes', $errorIdentifier->toString());
    }

    public function testFinalInAbstractClassReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::finalInAbstractClass();

        self::assertSame('ergebnis.finalInAbstractClass', $errorIdentifier->toString());
    }

    public function testFinalReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::final();

        self::assertSame('ergebnis.final', $errorIdentifier->toString());
    }

    public function testInvokeParentHookMethodReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::invokeParentHookMethod();

        self::assertSame('ergebnis.invokeParentHookMethod', $errorIdentifier->toString());
    }

    public function testNoAccessToStaticMemberViaInstanceReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noAccessToStaticMemberViaInstance();

        self::assertSame('ergebnis.noAccessToStaticMemberViaInstance', $errorIdentifier->toString());
    }

    public function testNoAssertReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noAssert();

        self::assertSame('ergebnis.noAssert', $errorIdentifier->toString());
    }

    public function testNoAssignByReferenceReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noAssignByReference();

        self::assertSame('ergebnis.noAssignByReference', $errorIdentifier->toString());
    }

    public function testNoCompactReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noCompact();

        self::assertSame('ergebnis.noCompact', $errorIdentifier->toString());
    }

    public function testNoConstructorParameterWithDefaultValueReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noConstructorParameterWithDefaultValue();

        self::assertSame('ergebnis.noConstructorParameterWithDefaultValue', $errorIdentifier->toString());
    }

    public function testNoErrorSuppressionReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noErrorSuppression();

        self::assertSame('ergebnis.noErrorSuppression', $errorIdentifier->toString());
    }

    public function testNoExtendsReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noExtends();

        self::assertSame('ergebnis.noExtends', $errorIdentifier->toString());
    }

    public function testNoEvalReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noEval();

        self::assertSame('ergebnis.noEval', $errorIdentifier->toString());
    }

    public function testNoExtractReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noExtract();

        self::assertSame('ergebnis.noExtract', $errorIdentifier->toString());
    }

    public function testNoGlobalReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noGlobal();

        self::assertSame('ergebnis.noGlobal', $errorIdentifier->toString());
    }

    public function testNoGotoReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noGoto();

        self::assertSame('ergebnis.noGoto', $errorIdentifier->toString());
    }

    public function testNoIssetReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noIsset();

        self::assertSame('ergebnis.noIsset', $errorIdentifier->toString());
    }

    public function testNoNamedArgumentReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noNamedArgument();

        self::assertSame('ergebnis.noNamedArgument', $errorIdentifier->toString());
    }

    public function testNoNullableReturnTypeDeclarationReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noNullableReturnTypeDeclaration();

        self::assertSame('ergebnis.noNullableReturnTypeDeclaration', $errorIdentifier->toString());
    }

    public function testNoParameterWithContainerTypeDeclarationReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noParameterWithContainerTypeDeclaration();

        self::assertSame('ergebnis.noParameterWithContainerTypeDeclaration', $errorIdentifier->toString());
    }

    public function testNoParameterPassedByReferenceReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noParameterPassedByReference();

        self::assertSame('ergebnis.noParameterPassedByReference', $errorIdentifier->toString());
    }

    public function testNoParameterWithNullDefaultValueReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noParameterWithNullDefaultValue();

        self::assertSame('ergebnis.noParameterWithNullDefaultValue', $errorIdentifier->toString());
    }

    public function testNoParameterWithNullableTypeDeclarationReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noParameterWithNullableTypeDeclaration();

        self::assertSame('ergebnis.noParameterWithNullableTypeDeclaration', $errorIdentifier->toString());
    }

    public function testNoPhpstanIgnoreReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noPhpstanIgnore();

        self::assertSame('ergebnis.noPhpstanIgnore', $errorIdentifier->toString());
    }

    public function testNoReturnByReferenceReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noReturnByReference();

        self::assertSame('ergebnis.noReturnByReference', $errorIdentifier->toString());
    }

    public function testNoSwitchReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noSwitch();

        self::assertSame('ergebnis.noSwitch', $errorIdentifier->toString());
    }

    public function testNoTernaryReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::noTernary();

        self::assertSame('ergebnis.noTernary', $errorIdentifier->toString());
    }

    public function testPrivateInFinalClassReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::privateInFinalClass();

        self::assertSame('ergebnis.privateInFinalClass', $errorIdentifier->toString());
    }

    public function testTestCaseWithSuffixReturnsErrorIdentifier(): void
    {
        $errorIdentifier = ErrorIdentifier::testCaseWithSuffix();

        self::assertSame('ergebnis.testCaseWithSuffix', $errorIdentifier->toString());
    }
}
