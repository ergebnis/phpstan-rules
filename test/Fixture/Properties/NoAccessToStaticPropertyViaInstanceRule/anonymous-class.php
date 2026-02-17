<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

$anonymous = new class() {
    public static string $bar = 'bar';

    public function baz(): void
    {
        self::$bar;
        self::$bar;
        $this::$bar;
    }
};

$anonymous::$bar;
