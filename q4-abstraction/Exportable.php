<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
