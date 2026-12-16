<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\CallLikes\NoNamedArgumentRule;

final class ClassReferencingItselfAndParentClass extends ExampleClass
{
    public function invoke(?ExampleClass $exampleClass): void
    {
        new self(bar: 9000);

        new static(bar: 9000);

        new parent(bar: 9000);

        self::create(bar: 9000);

        static::create(bar: 9000);

        parent::create(bar: 9000);

        $exampleClass?->bar(baz: 9000, qux: 9001);
    }
}
