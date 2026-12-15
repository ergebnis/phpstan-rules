<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoAccessToStaticMethodViaInstanceRule;

class OtherClassWithStaticMethod
{
    public static function bar(): string
    {
        return 'qux';
    }
}
