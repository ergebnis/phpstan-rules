<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterPassedByReferenceRule;

final class ClassExtendingAbstractClassWithMethodWithoutParametersWithMethodWithParameterExplicitlyPassedByReference extends AbstractClassWithMethodWithoutParametersToBeOverridden
{
    public function foo(&$bar = null)
    {
        return $bar;
    }
}
