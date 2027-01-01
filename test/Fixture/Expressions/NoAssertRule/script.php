<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Expressions\NoAssertRule;

use function assert as check;

function _assert(bool $condition): bool
{
    return $condition;
}

$value = 9000;

_assert(9000 === $value);

\assert(9000 === $value);

assert(9000 === $value);

aSsErT(9000 === $value);

check(9000 === $value);

$function = 'is_int';

$function($value);
