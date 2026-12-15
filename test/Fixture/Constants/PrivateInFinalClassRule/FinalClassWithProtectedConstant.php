<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstant
{
    protected const CONSTANT = 9000;
}
