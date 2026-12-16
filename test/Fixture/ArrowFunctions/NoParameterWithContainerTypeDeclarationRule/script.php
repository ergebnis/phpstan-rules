<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\ArrowFunctions\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

$foo = fn () => null;

$bar = fn (string $bar) => $bar;

$baz = fn (Container\ContainerInterface $container) => $container;

$qux = fn (?Container\ContainerInterface $container) => $container;

$quux = fn (Container\ContainerInterface|string $container) => $container;

$quz = fn (InterfaceExtendingContainerInterface $container) => $container;

$corge = fn (UnknownClass $unknown) => $unknown;

$grault = fn (
    string $bar,
    Container\ContainerInterface $container
) => $container;

$garply = fn (Container\ContainerInterface&\Countable $container) => $container;

$waldo = fn ((Container\ContainerInterface&\Countable)|null $container) => $container;
