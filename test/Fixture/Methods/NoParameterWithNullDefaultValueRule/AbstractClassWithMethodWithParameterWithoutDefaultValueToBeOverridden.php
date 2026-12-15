<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

abstract class AbstractClassWithMethodWithParameterWithoutDefaultValueToBeOverridden
{
    public function foo($bar)
    {
        return $bar;
    }
}
