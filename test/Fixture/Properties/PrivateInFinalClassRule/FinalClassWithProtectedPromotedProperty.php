<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

final class FinalClassWithProtectedPromotedProperty
{
    public function __construct(protected string $property)
    {
    }
}
