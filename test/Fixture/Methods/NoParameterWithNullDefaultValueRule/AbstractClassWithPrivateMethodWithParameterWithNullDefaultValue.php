<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

abstract class AbstractClassWithPrivateMethodWithParameterWithNullDefaultValue
{
    private function foo($bar = null)
    {
        return $bar;
    }
}
