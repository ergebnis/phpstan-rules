<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

trait TraitAccessingConstant
{
    public function accessConstantFromTrait(): int
    {
        return static::CONSTANT_ACCESSED_BY_TRAIT;
    }
}
