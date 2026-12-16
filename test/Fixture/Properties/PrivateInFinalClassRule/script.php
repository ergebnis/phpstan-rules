<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

$foo = new class() {
    protected $property;
};

$bar = new class() {
    private $property;
};
