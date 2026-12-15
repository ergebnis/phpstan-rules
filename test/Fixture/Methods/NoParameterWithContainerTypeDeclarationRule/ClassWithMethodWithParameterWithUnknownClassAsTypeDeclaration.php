<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithContainerTypeDeclarationRule;

final class ClassWithMethodWithParameterWithUnknownClassAsTypeDeclaration
{
    public function method(UnknownClass $unknown): void
    {
    }
}
