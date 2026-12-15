<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

/**
 * @param ClassWithStaticProperty|OtherClassWithStaticProperty $instance
 */
function accessStaticPropertyViaUnionOfInstances(object $instance): void
{
    $instance::$bar;
}
