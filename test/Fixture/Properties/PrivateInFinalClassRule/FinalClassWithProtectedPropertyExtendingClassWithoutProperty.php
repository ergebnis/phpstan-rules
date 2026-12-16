<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

final class FinalClassWithProtectedPropertyExtendingClassWithoutProperty extends ClassWithPrivateProperty
{
    protected $otherProperty = 9001;
}
