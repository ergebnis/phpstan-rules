<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Functions\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

interface InterfaceExtendingContainerInterface extends Container\ContainerInterface
{
}
