<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

trait TraitWithProtectedConstant
{
    protected const CONSTANT = 9000;
}
