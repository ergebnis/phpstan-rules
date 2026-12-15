<?php

declare(strict_types=1);

namespace Ergebnis\PHPStan\Rules\Test\Fixture\Methods\FinalInAbstractClassRule;

/**
 * @ORM\MappedSuperclass
 */
abstract class AbstractClassWithPublicMethodAndOrmMappedSuperclassAnnotationInMultilineDocBlock
{
    public function method(): void
    {
    }
}
