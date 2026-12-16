<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterPassedByReferenceRule;

trait TraitWithAbstractMethodWithParameterExplicitlyPassedByReference
{
    abstract public function foo(&$bar);
}
