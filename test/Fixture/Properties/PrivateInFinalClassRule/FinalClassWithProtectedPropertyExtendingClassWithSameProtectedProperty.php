<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

final class FinalClassWithProtectedPropertyExtendingClassWithSameProtectedProperty extends AbstractClassWithProtectedProperty
{
    protected $property;
}
