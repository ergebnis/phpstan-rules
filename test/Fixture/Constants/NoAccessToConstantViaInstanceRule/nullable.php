<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\NoAccessToConstantViaInstanceRule;

function accessConstantViaNullableInstance(?ClassWithConstant $instance): void
{
    $instance::BAZ;
}
