<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterPassedByReferenceRule;

final class ClassExtendingAbstractClassWithPrivateMethodWithParameterExplicitlyPassedByReference extends AbstractClassWithPrivateMethodWithParameterExplicitlyPassedByReference
{
    public function foo(&$bar)
    {
        return $bar;
    }
}
