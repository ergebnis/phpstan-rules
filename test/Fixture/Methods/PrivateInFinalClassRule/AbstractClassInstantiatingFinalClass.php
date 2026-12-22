<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

abstract class AbstractClassInstantiatingFinalClass
{
    private function __construct()
    {
    }

    public static function create(): self
    {
        return new FinalClassWithProtectedConstructorExtendingClassInstantiatingFinalClass(9001);
    }
}
