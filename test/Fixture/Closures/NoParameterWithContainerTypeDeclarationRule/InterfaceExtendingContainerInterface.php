<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Closures\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

interface InterfaceExtendingContainerInterface extends Container\ContainerInterface
{
}
