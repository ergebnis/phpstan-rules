<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullableTypeDeclarationRule;

final class ClassExtendingAbstractClassWithPrivateMethodWithParameterWithNullableTypeDeclaration extends AbstractClassWithPrivateMethodWithParameterWithNullableTypeDeclaration
{
    public function foo(?string $bar)
    {
        return $bar;
    }
}
