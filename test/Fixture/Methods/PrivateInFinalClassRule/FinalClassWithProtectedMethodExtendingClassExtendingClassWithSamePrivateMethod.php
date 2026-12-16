<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedMethodExtendingClassExtendingClassWithSamePrivateMethod extends ClassExtendingClassWithPrivateMethod
{
    protected function method(): void
    {
    }
}
