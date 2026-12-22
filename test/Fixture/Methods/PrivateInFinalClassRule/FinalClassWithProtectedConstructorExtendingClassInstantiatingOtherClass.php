<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstructorExtendingClassInstantiatingOtherClass extends AbstractClassInstantiatingOtherClass
{
    protected function __construct()
    {
    }
}
