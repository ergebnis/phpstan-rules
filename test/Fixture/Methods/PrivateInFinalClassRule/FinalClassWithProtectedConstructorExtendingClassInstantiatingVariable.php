<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstructorExtendingClassInstantiatingVariable extends AbstractClassInstantiatingVariable
{
    protected function __construct()
    {
    }
}
