<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPUnit\Framework\TestCase;
use App\DateHelper;
use InvalidArgumentException;

class InvalidFormatTest extends TestCase
{
    private $dateHelper;
    
    protected function setUp(): void
    {
        $this->dateHelper = new DateHelper();
    }
    
    public function testInvalidDateFormat()
    {
        $invalidFormats = [
            '01-01-2024', // обратный формат
            '2024/01/01', // неправильный разделитель
            '2024-01',    // неполная дата
            '2024-01-01-01', // лишняя часть
            'текст',      // не дата вообще
            '2024-13-01', // несуществующий месяц
        ];
        
        foreach ($invalidFormats as $format) {
            $this->expectException(InvalidArgumentException::class);
            $this->dateHelper->isFutureDate($format);
        }
    }
}