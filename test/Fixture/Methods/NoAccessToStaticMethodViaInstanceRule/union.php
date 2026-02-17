<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\NoAccessToStaticMethodViaInstanceRule;

/**
 * @param ClassWithStaticMethod|OtherClassWithStaticMethod $instance
 */
function callStaticMethodViaUnionOfInstances(object $instance): void
{
    $instance::bar();
}

/**
 * @param ClassWithStaticMethod|OtherClassWithInstanceMethod $instance
 */
function callMethodViaUnionOfInstancesWhereMethodIsNotStaticInOne(object $instance): void
{
    $instance::bar();
}
