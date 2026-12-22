<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstructorExtendingClassInstantiatingSelf extends AbstractClassInstantiatingSelf
{
    protected function __construct()
    {
    }
}
