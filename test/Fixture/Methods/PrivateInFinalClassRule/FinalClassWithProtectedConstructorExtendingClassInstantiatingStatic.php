<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstructorExtendingClassInstantiatingStatic extends AbstractClassInstantiatingStatic
{
    protected function __construct()
    {
    }
}
