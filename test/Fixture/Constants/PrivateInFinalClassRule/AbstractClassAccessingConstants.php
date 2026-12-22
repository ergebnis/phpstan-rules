<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

abstract class AbstractClassAccessingConstants
{
    use TraitAccessingConstant;
    private const PRIVATE_CONSTANT_ACCESSED_ON_STATIC = 9000;

    public function accessConstants(): array
    {
        return [
            static::CONSTANT_ACCESSED_ON_STATIC,
            static::PRIVATE_CONSTANT_ACCESSED_ON_STATIC,
            FinalClassWithProtectedConstantsExtendingClassAccessingConstants::CONSTANT_ACCESSED_ON_FINAL_CLASS,
            $this::CONSTANT_ACCESSED_ON_INSTANCE,
            self::CONSTANT_ACCESSED_ON_SELF,
        ];
    }

    public function accessConstantInAnonymousClass(): object
    {
        return new class() {
            public function accessConstant(): int
            {
                return FinalClassWithProtectedConstantsExtendingClassAccessingConstants::CONSTANT_ACCESSED_IN_ANONYMOUS_CLASS;
            }
        };
    }
}
