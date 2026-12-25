<?php
/*
 * Full Name: [MUHAMMAD ANIEQ ASYRANI BIN NAZRI]
 * Student Reg. Number: [18DIT25F1065]
 * Class: [DIT4E]
 * Track & Group: [SW4G3]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
namespace App\Booking;

class FeeCalculator
{
    public function __construct(private array $courts)
    {
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException("Invalid court id: $courtId");
        }
        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException("Invalid number of hours: $hours");
        }
        $startHour = (int) $startTime;
        if (!preg_match('/^\d{2}:00$/D', $startTime) || $startHour < 8 || $startHour + $hours > 22) {
            throw new \InvalidArgumentException("Invalid start time: $startTime for $hours hour(s)");
        }
        $totalFee = 0.0;
        for ($hour = $startHour; $hour < $startHour + $hours; $hour++) {
            $totalFee += $this->courts[$courtId][$hour >= 17 ? 'peakRate' : 'normalRate'];
        }
        if ($hours >= 3) {
            $totalFee *= 0.9;
        }
        return round($totalFee, 2);
    }
}
