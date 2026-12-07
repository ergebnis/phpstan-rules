<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpstan-rules
 */

namespace Ergebnis\PHPStan\Rules\Test\Unit;

use Ergebnis\PHPStan\Rules\Invocation;
use Ergebnis\PHPStan\Rules\Test;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\PHPStan\Rules\Invocation
 */
final class InvocationTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testAnyReturnsInvocation(): void
    {
        $invocation = Invocation::any();

        self::assertSame('any', $invocation->toString());
    }

    public function testFirstReturnsOrder(): void
    {
        $invocation = Invocation::first();

        self::assertSame('first', $invocation->toString());
    }

    public function testLastReturnsInvocation(): void
    {
        $invocation = Invocation::last();

        self::assertSame('last', $invocation->toString());
    }

    public function testNeverReturnsInvocation(): void
    {
        $invocation = Invocation::never();

        self::assertSame('never', $invocation->toString());
    }

    public function testFromStringRejectsUnknownValue(): void
    {
        $value = self::faker()->slug();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf(
            'Value needs to be one of "any", "first", "last", "never", got "%s" instead.',
            $value,
        ));

        Invocation::fromString($value);
    }

    /**
     * @dataProvider provideValue
     */
    public function testFromStringReturnsOrder(string $value): void
    {
        $order = Invocation::fromString($value);

        self::assertSame($value, $order->toString());
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValue(): iterable
    {
        $values = [
            'any' => 'any',
            'first' => 'first',
            'last' => 'last',
            'never' => 'never',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    public function testEqualsReturnsFalseWhenValuesAreDifferent(): void
    {
        $one = Invocation::any();
        $two = Invocation::last();

        self::assertFalse($one->equals($two));
    }

    /**
     * @dataProvider provideSameInvocations
     */
    public function testEqualsReturnsTrueWhenValueIsSame(
        Invocation $one,
        Invocation $two
    ): void {
        self::assertTrue($one->equals($two));
    }

    /**
     * @return \Generator<string, array{0: Invocation, 1: Invocation}>
     */
    public static function provideSameInvocations(): iterable
    {
        $values = [
            'any' => [
                Invocation::any(),
                Invocation::any(),
            ],
            'first' => [
                Invocation::first(),
                Invocation::first(),
            ],
            'last' => [
                Invocation::last(),
                Invocation::last(),
            ],
            'never' => [
                Invocation::never(),
                Invocation::never(),
            ],
        ];

        foreach ($values as $key => [$one, $two]) {
            yield $key => [
                $one,
                $two,
            ];
        }
    }
}
