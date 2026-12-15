<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullableTypeDeclarationRule;

final class ClassExtendingAbstractClassWithMethodWithoutParametersWithMethodWithParameterWithNullableTypeDeclaration extends AbstractClassWithMethodWithoutParametersToBeOverridden
{
    public function foo(?string $bar = null)
    {
        return $bar;
    }
}
