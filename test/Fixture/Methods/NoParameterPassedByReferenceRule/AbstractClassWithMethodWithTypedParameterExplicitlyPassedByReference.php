<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterPassedByReferenceRule;

abstract class AbstractClassWithMethodWithTypedParameterExplicitlyPassedByReference
{
    public function foo(Bar &$bar)
    {
        return $bar;
    }
}
