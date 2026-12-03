<?php
use PHPUnit\Framework\TestCase;

class UnitTest extends TestCase
{
    public function testBalanceLogic()
    {
        $deposit = 5000;
        $withdraw = 2000;
        $balance = $deposit - $withdraw;
        $this->assertEquals(3000, $balance, "Logic error");
    }
}