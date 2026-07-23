<?php
// Start php development server with command - "php -S localhost:8000"
// or just run php file using "php [filename].php"

// initialize composer > composer init
// install PHPUnit > composer require --dev phpunit/phpunit
// Use > php vendor/bin/phpunit


//require "test.php";


function addIntegers(int $a, int $b): int{
    return $a + $b;
}

echo addIntegers(2, 3);