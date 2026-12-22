<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

final class FinalClassWithProtectedPropertiesExtendingClassAccessingProperties extends AbstractClassExtendingClassAccessingProperties
{
    protected $propertyAccessedOnInstance = 9001;
    protected $propertyAccessedWithNullsafeOperator = 9001;
    protected static $propertyAccessedOnStatic = 9001;
    protected static $privatePropertyAccessedOnStatic = 9001;
    protected static $propertyAccessedOnFinalClass = 9001;
    protected static $propertyAccessedOnSelf = 9001;
    protected $privatePropertyAccessedOnInstance = 9001;
    protected $propertyNotAccessed = 9001;
    protected $propertyAccessedByTrait = 9001;
    protected static $propertyAccessedOnInstanceAsClass = 9001;
    protected $propertyAccessedInAnonymousClass = 9001;
}
