<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstructorExtendingClassInstantiatingFinalClass extends AbstractClassInstantiatingFinalClass
{
    protected function __construct(int $value)
    {
    }
}
