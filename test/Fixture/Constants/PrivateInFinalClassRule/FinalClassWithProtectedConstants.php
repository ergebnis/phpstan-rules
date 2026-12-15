<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstants
{
    protected const FIRST_CONSTANT = 9000;
    protected const SECOND_CONSTANT = 9001;
}
