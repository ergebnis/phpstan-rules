<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Expressions\NoExtractRule;

use function extract as unpack;

function _extract(array $values): array
{
    return $values;
}

$values = [
    'foo' => 9000,
    'bar' => 42,
];

$baz = _extract($values);

\extract($values);

eXtRaCt($values);

unpack($values);
