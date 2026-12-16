<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\FinalInAbstractClassRule;

use Doctrine\ORM;

#[ORM\Mapping\MappedSuperclass]
abstract class AbstractClassWithPublicMethodAndMappedSuperclassAttribute
{
    public function method(): void
    {
    }
}
