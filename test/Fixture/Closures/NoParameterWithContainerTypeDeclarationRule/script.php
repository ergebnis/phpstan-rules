<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Closures\NoParameterWithContainerTypeDeclarationRule;

use Psr\Container;

$foo = function () {
};

$bar = function (string $bar) {
    return $bar;
};

$baz = function (Container\ContainerInterface $container) {
    return $container;
};

$qux = function (?Container\ContainerInterface $container) {
    return $container;
};

$quux = function (Container\ContainerInterface|string $container) {
    return $container;
};

$quz = function (InterfaceExtendingContainerInterface $container) {
    return $container;
};

$corge = function (UnknownClass $unknown) {
    return $unknown;
};

$grault = function (
    string $bar,
    Container\ContainerInterface $container
) {
    return $container;
};

$garply = function (Container\ContainerInterface&\Countable $container) {
    return $container;
};

$waldo = function ((Container\ContainerInterface&\Countable)|null $container) {
    return $container;
};
