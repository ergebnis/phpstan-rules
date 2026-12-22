<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\PrivateInFinalClassRule;

trait TraitInvokingMethod
{
    public function invokeMethodFromTrait(): void
    {
        $this->methodInvokedByTrait();
    }
}
