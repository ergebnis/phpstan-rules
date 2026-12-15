<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

class ChildClassAccessingStaticPropertyViaKeyword extends ClassWithStaticProperty
{
    public function accessViaSelf(): string
    {
        return self::$bar;
    }

    public function accessViaStatic(): string
    {
        return static::$bar;
    }

    public function accessViaParent(): string
    {
        return parent::$bar;
    }
}
