<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

abstract class AbstractClassWithMethodWithParameterWithConstantDefaultValue
{
    public const BAR = null;

    public function foo($bar = self::BAR)
    {
        return $bar;
    }
}
