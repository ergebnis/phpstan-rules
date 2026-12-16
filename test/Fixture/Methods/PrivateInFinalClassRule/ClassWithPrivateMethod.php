<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

class ClassWithPrivateMethod
{
    private function method(): void
    {
    }
}
