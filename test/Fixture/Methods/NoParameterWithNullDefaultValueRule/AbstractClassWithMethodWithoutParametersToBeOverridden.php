<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

abstract class AbstractClassWithMethodWithoutParametersToBeOverridden
{
    public function foo(): void
    {
    }
}
