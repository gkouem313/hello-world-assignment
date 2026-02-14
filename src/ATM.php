<?php

declare(strict_types=1);

namespace ATM;

use ATM\Exception\InvalidAmountException;
use ATM\Exception\InsufficientFundsException;

/**
 * ATM with fixed 20 and 50 denominations.
 */
class ATM
{
    /**
     * Create an ATM with initial inventory.
     *
     * @param array<int, int> $notes
     */
    public function __construct(
        private array $notes = [20 => 0, 50 => 0]
    ) {
        $this->validateInitialNotes();
    }

    /**
     * Withdraw an amount.
     *
     * @param int $amount
     * @return array<int, int>
     * @throws InvalidAmountException
     * @throws InsufficientFundsException
     */
    public function withdraw(int $amount): array
    {
        $this->validateAmount($amount);
        
        if ($amount > $this->getTotalCash()) {
            throw new InsufficientFundsException(
                "Insufficient funds. Requested: $$amount, Available: " . $this->getTotalCash()
            );
        }
        
        $dispensed = $this->calculateDispense($amount);
        $this->updateInventory($dispensed);
        
        return $dispensed;
    }

    /**
     * Get current note inventory.
     *
     * @return array<int, int>
     */
    public function getBalance(): array
    {
        return $this->notes;
    }

    /**
     * Get total cash available.
     *
     * @return int
     */
    public function getTotalCash(): int
    {
        $total = 0;
        foreach ($this->notes as $denomination => $count) {
            $total += $denomination * $count;
        }
        return $total;
    }

    /**
     * Validate initial note inventory.
     *
     * @throws InvalidAmountException
     */
    private function validateInitialNotes(): void
    {
        foreach (array_keys($this->notes) as $denomination) {
            if (!in_array($denomination, [20, 50], true)) {
                throw new InvalidAmountException(
                    "Invalid denomination: $denomination. Only 20 and 50 are supported."
                );
            }
        }
        
        foreach ($this->notes as $denomination => $count) {
            if ($count < 0) {
                throw new InvalidAmountException(
                    "Note count cannot be negative for denomination $denomination"
                );
            }
        }
    }

    /**
     * Validate withdrawal amount.
     *
     * @param int $amount
     * @throws InvalidAmountException
     */
    private function validateAmount(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Amount must be positive");
        }
        
        if ($amount % 10 !== 0) {
            throw new InvalidAmountException(
                "Amount must be divisible by 10. Cannot dispense $amount"
            );
        }

        if (!$this->canRepresentAmount($amount)) {
            throw new InvalidAmountException(
                "Amount cannot be dispensed with 20 and 50 notes: $amount"
            );
        }
    }

    /**
     * Calculate note dispensing using a greedy fallback strategy.
     *
     * @param int $amount
     * @return array<int, int>
     * @throws InsufficientFundsException
     */
    private function calculateDispense(int $amount): array
    {
        $available50 = $this->notes[50] ?? 0;
        $available20 = $this->notes[20] ?? 0;

        $maxFifties = min(intdiv($amount, 50), $available50);

        for ($fifties = $maxFifties; $fifties >= 0; $fifties--) {
            $remaining = $amount - ($fifties * 50);

            if ($remaining % 20 !== 0) {
                continue;
            }

            $twenties = intdiv($remaining, 20);

            if ($twenties <= $available20) {
                $result = [];
                if ($fifties > 0) {
                    $result[50] = $fifties;
                }
                if ($twenties > 0) {
                    $result[20] = $twenties;
                }
                return $result;
            }
        }

        throw new InsufficientFundsException(
            "Cannot dispense $amount with available notes"
        );
    }

    /**
     * Update inventory by removing dispensed notes.
     *
     * @param array<int, int> $dispensedNotes
     */
    private function updateInventory(array $dispensedNotes): void
    {
        foreach ($dispensedNotes as $denomination => $count) {
            $this->notes[$denomination] -= $count;
        }
    }

    /**
     * Check if an amount can be represented using 20 and 50 notes.
     *
     * @param int $amount
     * @return bool
     */
    private function canRepresentAmount(int $amount): bool
    {
        for ($fifties = 0, $maxFifties = intdiv($amount, 50); $fifties <= $maxFifties; $fifties++) {
            $remaining = $amount - ($fifties * 50);
            if ($remaining % 20 === 0) {
                return true;
            }
        }

        return false;
    }
}
