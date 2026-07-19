<?php

use PHPUnit\Framework\TestCase;

final class ExampleTest extends TestCase
{
    public function testTwoValuesAreTheSame(): void
    {
        $this->assertSame($x, $y);
    }
}