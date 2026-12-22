<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

abstract class AbstractClassInstantiatingVariable
{
    private function __construct()
    {
    }

    public static function create(string $className): object
    {
        return new $className();
    }
}
