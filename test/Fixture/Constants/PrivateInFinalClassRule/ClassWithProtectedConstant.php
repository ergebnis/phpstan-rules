<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

class ClassWithProtectedConstant
{
    protected const CONSTANT = 9000;
}
