<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Functions\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

function foo()
{
}

function bar(string $bar)
{
    return $bar;
}

function baz(Container\ContainerInterface $container)
{
    return $container;
}

function qux(?Container\ContainerInterface $container)
{
    return $container;
}

function quux(Container\ContainerInterface|string $container)
{
    return $container;
}

function quz(InterfaceExtendingContainerInterface $container)
{
    return $container;
}

function corge(UnknownClass $unknown)
{
    return $unknown;
}

function grault(
    string $bar,
    Container\ContainerInterface $container
) {
    return $container;
}

function garply(Container\ContainerInterface&\Countable $container)
{
    return $container;
}

function waldo((Container\ContainerInterface&\Countable)|null $container)
{
    return $container;
}
