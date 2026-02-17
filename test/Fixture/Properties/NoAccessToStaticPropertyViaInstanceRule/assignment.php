<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\NoAccessToStaticPropertyViaInstanceRule;

$instance = new ClassWithStaticProperty();

ClassWithStaticProperty::$bar = 'baz';

$instance::$bar = 'qux';
