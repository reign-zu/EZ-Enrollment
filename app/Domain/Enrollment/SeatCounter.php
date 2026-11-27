<?php

namespace App\Domain\Enrollment;

class SeatCounter
{
    public function __construct(
        private readonly int $capacity,
        private int $occupiedSeats,
    ) {
        if ($capacity < 0 || $occupiedSeats < 0) {
            throw new \InvalidArgumentException('Seat capacity and occupied seats cannot be negative.');
        }
    }

    public function reserveSeat(): void
    {
        if ($this->occupiedSeats >= $this->capacity) {
            throw new EnrollmentException('This subject has reached its enrollment capacity.');
        }

        $this->occupiedSeats++;
    }

    public function releaseSeat(): void
    {
        if ($this->occupiedSeats === 0) {
            throw new EnrollmentException('There are no occupied seats to release.');
        }

        $this->occupiedSeats--;
    }
}
