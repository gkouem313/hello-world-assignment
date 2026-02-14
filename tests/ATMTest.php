<?php

declare(strict_types=1);

namespace ATM\Tests;

use ATM\ATM;
use ATM\Exception\InsufficientFundsException;
use ATM\Exception\InvalidAmountException;
use PHPUnit\Framework\TestCase;

final class ATMTest extends TestCase
{
    public function testWithdrawExactNotes(): void
    {
        $atm = new ATM([20 => 1, 50 => 1]);

        $dispensed = $atm->withdraw(70);

        $this->assertSame([50 => 1, 20 => 1], $dispensed);
    }

    public function testWithdrawFallbackUsesTwenties(): void
    {
        $atm = new ATM([20 => 5, 50 => 2]);

        $dispensed = $atm->withdraw(60);

        $this->assertSame([20 => 3], $dispensed);
    }

    public function testInvalidAmountNonPositive(): void
    {
        $atm = new ATM([20 => 1, 50 => 1]);

        $this->expectException(InvalidAmountException::class);
        $atm->withdraw(0);
    }

    public function testInvalidAmountNotRepresentable(): void
    {
        $atm = new ATM([20 => 10, 50 => 10]);

        $this->expectException(InvalidAmountException::class);
        $atm->withdraw(30);
    }

    public function testInsufficientFundsTotalCash(): void
    {
        $atm = new ATM([20 => 1, 50 => 0]);

        $this->expectException(InsufficientFundsException::class);
        $atm->withdraw(50);
    }

    public function testInventoryUpdatesAfterWithdrawal(): void
    {
        $atm = new ATM([20 => 3, 50 => 1]);

        $dispensed = $atm->withdraw(90);

        $this->assertSame([50 => 1, 20 => 2], $dispensed);
        $this->assertSame([20 => 1, 50 => 0], $atm->getBalance());
    }

    public function testCannotDispenseWithAvailableNotes(): void
    {
        $atm = new ATM([20 => 1, 50 => 1]);

        $this->expectException(InsufficientFundsException::class);
        $atm->withdraw(60);
    }
}
