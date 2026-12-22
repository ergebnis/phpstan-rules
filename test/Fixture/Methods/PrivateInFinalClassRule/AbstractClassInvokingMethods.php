<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

abstract class AbstractClassInvokingMethods
{
    use TraitInvokingMethod;

    public function invokeMethods(?self $other): void
    {
        $this->methodInvokedOnInstance();
        $this->METHODINVOKEDWITHDIFFERENTCASE();
        $this->privateMethodInvokedOnInstance();

        $other?->methodInvokedWithNullsafeOperator();

        static::methodInvokedOnStatic();
        static::privateMethodInvokedOnStatic();
        static::METHODINVOKEDONSTATICWITHDIFFERENTCASE();

        $this::methodInvokedOnInstanceAsClass();

        self::methodInvokedOnSelf();

        FinalClassWithProtectedMethodsExtendingClassInvokingMethods::methodInvokedOnFinalClass();

        clone $this;
    }

    public function invokeMethodInAnonymousClass(): object
    {
        return new class() {
            public function invokeMethod(FinalClassWithProtectedMethodsExtendingClassInvokingMethods $object): void
            {
                $object->methodInvokedInAnonymousClass();
            }
        };
    }

    private function privateMethodInvokedOnInstance(): void
    {
    }

    private static function privateMethodInvokedOnStatic(): void
    {
    }
}
