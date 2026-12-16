<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullableTypeDeclarationRule;

abstract class AbstractClassWithPrivateMethodWithParameterWithNullableTypeDeclaration
{
    private function foo(?string $bar)
    {
        return $bar;
    }
}
