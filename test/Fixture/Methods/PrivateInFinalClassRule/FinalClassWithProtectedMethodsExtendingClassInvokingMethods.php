<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedMethodsExtendingClassInvokingMethods extends AbstractClassExtendingClassInvokingMethods
{
    protected function __clone()
    {
    }

    protected function methodInvokedOnInstance(): void
    {
    }

    protected function methodInvokedWithDifferentCase(): void
    {
    }

    protected function methodInvokedWithNullsafeOperator(): void
    {
    }

    protected function methodInvokedByTrait(): void
    {
    }

    protected static function methodInvokedOnStatic(): void
    {
    }

    protected static function privateMethodInvokedOnStatic(): void
    {
    }

    protected static function methodInvokedOnFinalClass(): void
    {
    }

    protected static function methodInvokedOnSelf(): void
    {
    }

    protected function privateMethodInvokedOnInstance(): void
    {
    }

    protected function methodNotInvoked(): void
    {
    }

    protected static function methodInvokedOnStaticWithDifferentCase(): void
    {
    }

    protected static function methodInvokedOnInstanceAsClass(): void
    {
    }

    protected function methodInvokedInAnonymousClass(): void
    {
    }
}
