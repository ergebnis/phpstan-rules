<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\ArrowFunctions\NoReturnByReferenceRule;

$values = [];

$foo = fn (): array => $values;

$bar = fn &(): array => $values;

$baz = static fn (): array => $values;

$qux = static fn &(): array => $values;

final class Registry
{
    private array $values = [];

    public function copy(): \Closure
    {
        return fn (): array => $this->values;
    }

    public function reference(): \Closure
    {
        return fn &(): array => $this->values;
    }
}
