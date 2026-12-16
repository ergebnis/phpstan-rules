<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

$foo = new class() {
    protected const CONSTANT = 9000;
};

$bar = new class() {
    private const CONSTANT = 9000;
};
