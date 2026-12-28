<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
