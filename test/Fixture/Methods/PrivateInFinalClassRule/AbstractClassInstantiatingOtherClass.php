<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

abstract class AbstractClassInstantiatingOtherClass
{
    private function __construct()
    {
    }

    public static function create(): object
    {
        return new FinalClassWithPublicMethod();
    }
}
