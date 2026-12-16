<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullDefaultValueRule;

trait TraitWithAbstractMethodWithParameterWithNullDefaultValue
{
    abstract public function foo($bar = null);
}
