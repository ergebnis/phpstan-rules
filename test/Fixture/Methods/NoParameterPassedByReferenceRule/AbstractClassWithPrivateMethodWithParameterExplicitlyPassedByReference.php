<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterPassedByReferenceRule;

abstract class AbstractClassWithPrivateMethodWithParameterExplicitlyPassedByReference
{
    private function foo(&$bar)
    {
        return $bar;
    }
}
