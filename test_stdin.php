<?php
/**
 * Test script to verify STDIN functionality in debug console
 */

echo "Testing STDIN in debug console\n";
echo "================================\n\n";

// Test 1: Simple input
echo "Test 1: Enter your name: ";
$name = trim(fgets(STDIN));
echo "Hello, $name!\n\n";

// Test 2: Multiple inputs
echo "Test 2: Enter a number: ";
$number = (int) trim(fgets(STDIN));
echo "You entered: $number\n";
echo "Double of that is: " . ($number * 2) . "\n\n";

// Test 3: Yes/No prompt
echo "Test 3: Continue? (y/n): ";
$answer = strtolower(trim(fgets(STDIN)));
if ($answer === 'y' || $answer === 'yes') {
    echo "Great! Continuing...\n";
} else {
    echo "Stopping here.\n";
}

echo "\nAll tests completed successfully!\n";