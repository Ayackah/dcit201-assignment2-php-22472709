<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
