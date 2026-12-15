<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

function accessStaticPropertyViaNullableInstance(?ClassWithStaticProperty $instance): void
{
    $instance::$bar;
}
