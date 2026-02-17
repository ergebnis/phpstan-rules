<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\NoAccessToConstantViaInstanceRule;

/**
 * @param ClassWithConstant|OtherClassWithConstant $instance
 */
function accessConstantViaUnionOfInstances(object $instance): void
{
    $instance::BAZ;
}
