<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Constants\PrivateInFinalClassRule;

final class FinalClassWithProtectedConstantsExtendingClassAccessingConstants extends AbstractClassExtendingClassAccessingConstants
{
    protected const CONSTANT_ACCESSED_ON_STATIC = 9001;
    protected const PRIVATE_CONSTANT_ACCESSED_ON_STATIC = 9001;
    protected const CONSTANT_ACCESSED_ON_FINAL_CLASS = 9001;
    protected const CONSTANT_ACCESSED_ON_INSTANCE = 9001;
    protected const CONSTANT_ACCESSED_ON_SELF = 9001;
    protected const CONSTANT_NOT_ACCESSED = 9001;
    protected const CONSTANT_ACCESSED_BY_TRAIT = 9001;
    protected const CONSTANT_ACCESSED_IN_ANONYMOUS_CLASS = 9001;
}
