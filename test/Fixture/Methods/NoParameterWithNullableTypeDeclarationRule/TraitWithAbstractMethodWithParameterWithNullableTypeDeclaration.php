<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithNullableTypeDeclarationRule;

trait TraitWithAbstractMethodWithParameterWithNullableTypeDeclaration
{
    abstract public function foo(?string $bar);
}
