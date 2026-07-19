<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require dirname(__DIR__) . "/index.php";

final class FunctionsTest extends TestCase
{
    public function testAddTwoPossitveIntegers(): void 
    {
        $this->assertSame(5, addIntegers(2, 3));
    }

    public function testAddTwoNegativeIntegers(): void
    {
        $this->assertSame(-5, addIntegers(-2, -3));
    }

    public function testAddNegativeAndPositiveInteger(): void
    {
        $this->assertSame(1, addIntegers(-2, 3));
    }

    public function testAddZeroToInteger(): void
    {
        $this->assertSame(3, addIntegers(3, 0));
    }

    public function testAddingIsCommunitive(): void
    {
        $this->assertSame(addIntegers(2, 3), addIntegers(3, 2));
    }
}