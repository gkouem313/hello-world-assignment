<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ATM\ATM;
use ATM\Exception\ATMException;

echo "=== ATM Simulation ===\n\n";
echo "Enter initial inventory (or press Enter for default: 10x20, 5x50):\n";

$twentiesInput = trim(readline("Number of 20 notes: "));
$fiftiesInput = trim(readline("Number of 50 notes: "));
$twenties = $twentiesInput === '' ? 10 : (int) $twentiesInput;
$fifties = $fiftiesInput === '' ? 5 : (int) $fiftiesInput;

try {
    $atm = new ATM([20 => $twenties, 50 => $fifties]);
    echo "\nATM initialized successfully!\n\n";
} catch (ATMException $e) {
    echo "\nError: {$e->getMessage()}\n";
    exit(1);
}

while (true) {
    echo str_repeat('-', 60) . "\n";
    
    echo "Commands:\n";
    echo "  [amount] - Withdraw amount\n";
    echo "  balance  - Show current balance\n";
    echo "  quit     - Exit\n\n";
    
    $input = trim(readline("Enter command: "));
    
    if (empty($input)) {
        continue;
    }

    if (strtolower($input) === 'quit' || strtolower($input) === 'exit') {
        echo "\nThank you for using ATM Simulation. Goodbye!\n";
        break;
    }
    
    if (strtolower($input) === 'balance') {
        echo "\n";
        printBalance($atm);
        echo "\n";
        continue;
    }

    if (is_numeric($input)) {
        $amount = (int) $input;
        
        try {
            $dispensed = $atm->withdraw($amount);
            
            echo "Success! Dispensed notes:\n";
            foreach ($dispensed as $denomination => $count) {
                echo "  $denomination x $count = " . ($denomination * $count) . "\n";
            }
            echo "\n";
            
        } catch (ATMException $e) {
            echo "Error: {$e->getMessage()}\n\n";
        }
    } else {
        echo "Invalid command. Please enter a number to withdraw, 'balance', or 'quit'.\n\n";
    }
}

function printBalance(ATM $atm): void
{
    $balance = $atm->getBalance();
    $total = $atm->getTotalCash();
    
    echo "Current ATM Balance:\n";
    foreach ($balance as $denomination => $count) {
        echo "  $denomination x $count = " . ($denomination * $count) . "\n";
    }
    echo "  ---\n";
    echo "  Total: $total\n";
}
