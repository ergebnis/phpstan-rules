<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Closures\NoReturnByReferenceRule;

$foo = function (): void {
};

$bar = function &($bar) {
    return $bar;
};

$baz = static function (): void {
};

$qux = static function &($qux) {
    return $qux;
};
