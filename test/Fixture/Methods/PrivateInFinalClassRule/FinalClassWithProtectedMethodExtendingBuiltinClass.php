<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedMethodExtendingBuiltinClass extends \ArrayObject
{
    protected function method(): void
    {
    }
}
