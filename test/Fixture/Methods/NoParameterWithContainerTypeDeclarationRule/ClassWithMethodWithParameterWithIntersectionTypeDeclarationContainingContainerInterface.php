<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

final class ClassWithMethodWithParameterWithIntersectionTypeDeclarationContainingContainerInterface
{
    public function method(Container\ContainerInterface&\Countable $container): void
    {
    }
}
