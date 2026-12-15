<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

final class ClassExtendingAbstractClassWithMethodWithoutParametersWithMethodWithParameterWithNullDefaultValue extends AbstractClassWithMethodWithoutParametersToBeOverridden
{
    public function foo($bar = null)
    {
        return $bar;
    }
}
