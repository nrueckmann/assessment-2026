<?php

declare(strict_types=1);

namespace Interview\CostRanges\Tests;

use DomainException;
use Interview\CostRanges\CostRangeValidator;
use PHPUnit\Framework\TestCase;

final class CostRangeValidatorTest extends TestCase
{
    public function test_empty_list_is_valid(): void
    {
        self::assertSame([], $this->validator()->validate([]));
    }

    public function test_single_fixed_cost_is_valid(): void
    {
        $costs = [['type' => 'fixed', 'amount' => 500]];

        self::assertSame($costs, $this->validator()->validate($costs));
    }

    public function test_fixed_cost_cannot_have_weight_fields(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Fixed costs must not contain weight fields.');

        $this->validator()->validate([
            ['type' => 'fixed', 'amount' => 500, 'min_weight' => 0],
        ]);
    }

    public function test_fixed_and_weight_based_costs_cannot_be_mixed(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Fixed costs cannot be mixed with weight-based costs.');

        $this->validator()->validate([
            ['type' => 'fixed', 'amount' => 500],
            ['type' => 'weight_based', 'amount' => 700, 'min_weight' => 0, 'max_weight' => 1000],
        ]);
    }

    public function test_multiple_fixed_costs_are_invalid(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Only one fixed cost is allowed.');

        $this->validator()->validate([
            ['type' => 'fixed', 'amount' => 500],
            ['type' => 'fixed', 'amount' => 700],
        ]);
    }

    public function test_weight_based_costs_are_sorted_by_min_weight(): void
    {
        $result = $this->validator()->validate([
            ['type' => 'weight_based', 'amount' => 900, 'min_weight' => 1001, 'max_weight' => 2000],
            ['type' => 'weight_based', 'amount' => 700, 'min_weight' => 0, 'max_weight' => 1000],
        ]);

        self::assertSame(0, $result[0]['min_weight']);
        self::assertSame(1001, $result[1]['min_weight']);
    }

    public function test_weight_based_ranges_must_not_overlap(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Weight-based cost ranges must not overlap.');

        $this->validator()->validate([
            ['type' => 'weight_based', 'amount' => 700, 'min_weight' => 0, 'max_weight' => 1000],
            ['type' => 'weight_based', 'amount' => 900, 'min_weight' => 1000, 'max_weight' => 2000],
        ]);
    }

    public function test_weight_based_ranges_may_have_gaps(): void
    {
        $costs = [
            ['type' => 'weight_based', 'amount' => 700, 'min_weight' => 0, 'max_weight' => 1000],
            ['type' => 'weight_based', 'amount' => 900, 'min_weight' => 1500, 'max_weight' => 2000],
        ];

        self::assertSame($costs, $this->validator()->validate($costs));
    }

    public function test_min_weight_must_be_less_than_or_equal_to_max_weight(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Minimum weight must be less than or equal to maximum weight.');

        $this->validator()->validate([
            ['type' => 'weight_based', 'amount' => 700, 'min_weight' => 1000, 'max_weight' => 999],
        ]);
    }

    public function test_unknown_fields_are_invalid(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cost contains an unknown field.');

        $this->validator()->validate([
            ['type' => 'fixed', 'amount' => 500, 'currency' => 'EUR'],
        ]);
    }

    public function test_amount_and_weight_fields_must_be_integers(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cost amount must be an integer.');

        $this->validator()->validate([
            ['type' => 'fixed', 'amount' => '500'],
        ]);
    }

    private function validator(): CostRangeValidator
    {
        return new CostRangeValidator();
    }
}
