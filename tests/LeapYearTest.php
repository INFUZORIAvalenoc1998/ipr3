<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPUnit\Framework\TestCase;
use App\DateHelper;

class LeapYearTest extends TestCase
{
    private $dateHelper;
    
    protected function setUp(): void
    {
        $this->dateHelper = new DateHelper();
    }
    
    public function testLeapYear2024()
    {
        // Проверка разницы дней в феврале високосного года
        $this->assertEquals(29, $this->dateHelper->getDifferenceInDays('2024-02-01', '2024-03-01'));
        
        // Добавление дней с переходом через 29 февраля
        $this->assertEquals('2024-02-29', $this->dateHelper->addDays('2024-02-28', 1));
        $this->assertEquals('2024-03-01', $this->dateHelper->addDays('2024-02-28', 2));
    }
    
    public function testNonLeapYear2023()
    {
        // Проверка разницы дней в феврале невисокосного года
        $this->assertEquals(28, $this->dateHelper->getDifferenceInDays('2023-02-01', '2023-03-01'));
    }
}