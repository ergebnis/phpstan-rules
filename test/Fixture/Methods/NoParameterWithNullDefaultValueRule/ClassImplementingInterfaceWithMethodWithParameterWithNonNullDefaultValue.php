<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

final class ClassImplementingInterfaceWithMethodWithParameterWithNonNullDefaultValue implements InterfaceWithMethodWithParameterWithNonNullDefaultValue
{
    public function foo($bar = null)
    {
        return $bar;
    }
}
