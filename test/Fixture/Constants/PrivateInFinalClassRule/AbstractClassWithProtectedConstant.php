<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

abstract class AbstractClassWithProtectedConstant
{
    protected const CONSTANT = 9000;
}
