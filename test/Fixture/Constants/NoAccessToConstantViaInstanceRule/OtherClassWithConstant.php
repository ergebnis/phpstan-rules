<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\NoAccessToConstantViaInstanceRule;

class OtherClassWithConstant
{
    public const BAZ = 'qux';
}
