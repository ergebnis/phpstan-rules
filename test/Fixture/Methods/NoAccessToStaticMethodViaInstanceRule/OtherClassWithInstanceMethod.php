<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoAccessToStaticMethodViaInstanceRule;

class OtherClassWithInstanceMethod
{
    public function bar(): string
    {
        return 'qux';
    }
}
