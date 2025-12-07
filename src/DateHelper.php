<?php

namespace App;

use DateTime;
use DateInterval;
use InvalidArgumentException;  // ← Это ВАЖНО!

class DateHelper
{
    /**
     * Проверяет, является ли дата будущей
     */
    public function isFutureDate(string $dateString): bool
    {
        $this->validateDateString($dateString);
        
        $inputDate = new DateTime($dateString);
        $currentDate = new DateTime('today');
        
        return $inputDate > $currentDate;
    }

    /**
     * Вычисляет разницу в днях между двумя датами
     */
    public function getDifferenceInDays(string $date1, string $date2): int
    {
        $this->validateDateString($date1);
        $this->validateDateString($date2);
        
        $datetime1 = new DateTime($date1);
        $datetime2 = new DateTime($date2);
        
        $interval = $datetime1->diff($datetime2);
        
        return abs($interval->days);
    }

    /**
     * Добавляет указанное количество дней к дате
     */
    public function addDays(string $dateString, int $days): string
    {
        $this->validateDateString($dateString);
        
        if ($days < 0) {
            throw new InvalidArgumentException('Количество дней не может быть отрицательным');
        }
        
        $date = new DateTime($dateString);
        $interval = new DateInterval("P{$days}D");
        $date->add($interval);
        
        return $date->format('Y-m-d');
    }

    /**
     * Валидирует строку с датой
     */
    private function validateDateString(string $dateString): void
    {
        if (empty($dateString)) {
            throw new InvalidArgumentException('Дата не может быть пустой строкой');
        }
        
        $dateParts = explode('-', $dateString);
        
        if (count($dateParts) !== 3) {
            throw new InvalidArgumentException('Неверный формат даты. Ожидается Y-m-d');
        }
        
        [$year, $month, $day] = $dateParts;
        
        if (!checkdate((int)$month, (int)$day, (int)$year)) {
            throw new InvalidArgumentException('Некорректная дата');
        }
    }
}