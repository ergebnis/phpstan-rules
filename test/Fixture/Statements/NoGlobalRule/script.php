<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Statements\NoGlobalRule;

$foo = 9000;
$bar = 42;

function foo(): int
{
    global $foo;

    return $foo;
}

function bar(): int
{
    global $foo, $bar;

    return $foo + $bar;
}

function baz(int $foo): int
{
    return $foo;
}

final class Qux
{
    public function quux(): int
    {
        global $foo;

        return $foo;
    }
}

$corge = static function (): int {
    global $bar;

    return $bar;
};
