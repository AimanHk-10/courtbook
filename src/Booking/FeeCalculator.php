<?php
/*
 * Full Name: MUHAMMAD AIMAN HAKIM BIN HOSMAN
 * Student Reg. Number: 18DIT25F1010
 * Class: DIT4E
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException('Please select a valid court.');
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking duration must be between 1 and 4 hours.');
        }

        if (!preg_match('/^(08|09|10|11|12|13|14|15|16|17|18|19|20|21):00$/', $startTime)) {
            throw new InvalidArgumentException('Please select a valid full-hour starting time.');
        }

        $startHour = (int)substr($startTime, 0, 2);
        if ($startHour + $hours > 22) {
            throw new InvalidArgumentException('The booking must finish by 22:00.');
        }

        $court = $this->courts[$courtId];
        $total = 0.0;

        for ($hour = $startHour; $hour < $startHour + $hours; $hour++) {
            $total += ($hour >= 17 && $hour < 22)
                ? (float)$court['peakRate']
                : (float)$court['normalRate'];
        }

        if ($hours >= 3) {
            $total *= 0.90;
        }

        return round($total, 2);
    }
}
