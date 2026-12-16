<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

final class ClassExtendingAbstractClassWithPrivateMethodWithParameterWithNullDefaultValue extends AbstractClassWithPrivateMethodWithParameterWithNullDefaultValue
{
    public function foo($bar = null)
    {
        return $bar;
    }
}
