<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

class OtherClassWithStaticProperty
{
    public static string $bar = 'qux';
}
