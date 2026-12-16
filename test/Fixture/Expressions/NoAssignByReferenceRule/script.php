<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Expressions\NoAssignByReferenceRule;

$foo = 'bar';

$bar = $foo;

$baz = &$foo;

$values = [
    'foo',
];

foreach ($values as $value) {
}

foreach ($values as &$value) {
}

$count = 0;

$closure = static function () use ($count): void {
    echo $count;
};

$closure = static function () use (&$count): void {
    ++$count;
};

$array = [
    $count,
];

$array = [
    &$count,
];

[$first] = $values;

[&$first] = $values;

$object = new \stdClass();

$object->property = &$count;

$array['key'] = &$count;

['key' => &$first] = $values;

foreach ($values as [&$first]) {
}

$closure = static function () use ($count, &$first): void {
    $first += $count;
};

foreach ($values as [$first]) {
}

foreach ($values as [, &$second]) {
}

foreach ($values as [[&$first]]) {
}

[[&$first]] = $values;

foreach ($values as ['key' => [&$first]]) {
}
