<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

trait TraitAccessingProperty
{
    public function accessPropertyFromTrait(): int
    {
        return $this->propertyAccessedByTrait;
    }
}
