<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

final class FinalClassWithProtectedPropertyExtendingClassWithSamePrivateProperty extends ClassWithPrivateProperty
{
    protected $property = 9001;
}
