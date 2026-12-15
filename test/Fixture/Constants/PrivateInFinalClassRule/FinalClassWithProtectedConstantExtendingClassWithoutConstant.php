<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstantExtendingClassWithoutConstant extends ClassWithPrivateConstant
{
    protected const OTHER_CONSTANT = 9001;
}
