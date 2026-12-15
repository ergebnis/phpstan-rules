<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Statements\NoGotoRule;

$attempts = 0;

retry:

++$attempts;

if (3 > $attempts) {
    goto retry;
}

while (5 > $attempts) {
    ++$attempts;
}

function foo(int $value): int
{
    if (0 > $value) {
        goto negative;
    }

    return $value;
    negative:

    return -$value;
}

final class Bar
{
    public function baz(int $value): int
    {
        if (0 > $value) {
            goto negative;
        }

        return $value;
        negative:

        return -$value;
    }
}
