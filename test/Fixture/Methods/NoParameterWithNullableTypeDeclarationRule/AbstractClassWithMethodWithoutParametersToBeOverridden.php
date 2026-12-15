<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullableTypeDeclarationRule;

abstract class AbstractClassWithMethodWithoutParametersToBeOverridden
{
    public function foo(): void
    {
    }
}
