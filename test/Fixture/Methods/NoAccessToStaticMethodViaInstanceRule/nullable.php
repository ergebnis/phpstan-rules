<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoAccessToStaticMethodViaInstanceRule;

function callStaticMethodViaNullableInstance(?ClassWithStaticMethod $instance): void
{
    $instance::bar();
}
