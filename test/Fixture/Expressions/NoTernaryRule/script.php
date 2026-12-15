<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Expressions\NoTernaryRule;

$foo = 'foo';

if ('' === $foo) {
    $bar = 'bar';
} else {
    $bar = $foo;
}

$baz = '' === $foo ? 'bar' : $foo;

$qux = $foo ?: 'bar';

$quux = '' === $foo ? 'bar' : ('baz' === $foo ? 'qux' : $foo);
