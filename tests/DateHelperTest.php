<?php

require_once __DIR__ . '/../bootstrap.php';

use PHPUnit\Framework\TestCase;
use App\DateHelper;
use InvalidArgumentException;

class DateHelperTest extends TestCase
{
    private $dateHelper;

    protected function setUp(): void
    {
        $this->dateHelper = new DateHelper();
    }

    // Тесты для isFutureDate
    public function testIsFutureDateWithFutureDate(): void
    {
        $futureDate = date('Y-m-d', strtotime('+1 day'));
        $this->assertTrue($this->dateHelper->isFutureDate($futureDate));
    }

    public function testIsFutureDateWithPastDate(): void
    {
        $pastDate = date('Y-m-d', strtotime('-1 day'));
        $this->assertFalse($this->dateHelper->isFutureDate($pastDate));
    }

    public function testIsFutureDateWithToday(): void
    {
        $today = date('Y-m-d');
        $this->assertFalse($this->dateHelper->isFutureDate($today));
    }

    public function testIsFutureDateWithInvalidFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->dateHelper->isFutureDate('invalid-date');
    }

    public function testIsFutureDateWithEmptyString(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->dateHelper->isFutureDate('');
    }

    public function testIsFutureDateWithInvalidDate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->dateHelper->isFutureDate('2023-02-30');
    }

    // Тесты для getDifferenceInDays
    public function testGetDifferenceInDays(): void
    {
        $this->assertEquals(1, $this->dateHelper->getDifferenceInDays('2024-01-01', '2024-01-02'));
    }

    public function testGetDifferenceInDaysWithSameDate(): void
    {
        $this->assertEquals(0, $this->dateHelper->getDifferenceInDays('2024-01-01', '2024-01-01'));
    }

    public function testGetDifferenceInDaysWithDateOrderReversed(): void
    {
        $this->assertEquals(1, $this->dateHelper->getDifferenceInDays('2024-01-02', '2024-01-01'));
    }

    public function testGetDifferenceInDaysWithLeapYear(): void
    {
        $this->assertEquals(29, $this->dateHelper->getDifferenceInDays('2024-02-01', '2024-03-01'));
    }

    // Тесты для addDays
    public function testAddDays(): void
    {
        $this->assertEquals('2024-01-02', $this->dateHelper->addDays('2024-01-01', 1));
    }

    public function testAddZeroDays(): void
    {
        $this->assertEquals('2024-01-01', $this->dateHelper->addDays('2024-01-01', 0));
    }

    public function testAddDaysCrossingMonth(): void
    {
        $this->assertEquals('2024-02-01', $this->dateHelper->addDays('2024-01-31', 1));
    }

    public function testAddDaysWithNegativeDays(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Количество дней не может быть отрицательным');
        $this->dateHelper->addDays('2024-01-01', -1);
    }

    public function testAddDaysWithInvalidDate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->dateHelper->addDays('2023-02-30', 1);
    }
}