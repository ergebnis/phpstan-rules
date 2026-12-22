<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Properties\PrivateInFinalClassRule;

abstract class AbstractClassAccessingProperties
{
    use TraitAccessingProperty;

    private $privatePropertyAccessedOnInstance = 9000;
    private static $privatePropertyAccessedOnStatic = 9000;

    public function accessProperties(?self $other): array
    {
        return [
            $this->propertyAccessedOnInstance,
            $this->privatePropertyAccessedOnInstance,
            $other?->propertyAccessedWithNullsafeOperator,
            static::$propertyAccessedOnStatic,
            static::$privatePropertyAccessedOnStatic,
            FinalClassWithProtectedPropertiesExtendingClassAccessingProperties::$propertyAccessedOnFinalClass,
            self::$propertyAccessedOnSelf,
            $this::$propertyAccessedOnInstanceAsClass,
        ];
    }

    public function accessPropertyInAnonymousClass(): object
    {
        return new class() {
            public function accessProperty(FinalClassWithProtectedPropertiesExtendingClassAccessingProperties $object): int
            {
                return $object->propertyAccessedInAnonymousClass;
            }
        };
    }
}
