<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedMethodExtendingClassWithSamePrivateMethod extends ClassWithPrivateMethod
{
    protected function method(): void
    {
    }
}
