<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

abstract class AbstractClassInstantiatingStatic
{
    private function __construct()
    {
    }

    public static function create(): self
    {
        return new static();
    }
}
