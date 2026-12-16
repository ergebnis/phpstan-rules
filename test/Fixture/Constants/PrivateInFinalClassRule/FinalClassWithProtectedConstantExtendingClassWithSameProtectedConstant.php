<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstantExtendingClassWithSameProtectedConstant extends AbstractClassWithProtectedConstant
{
    protected const CONSTANT = 9001;
}
