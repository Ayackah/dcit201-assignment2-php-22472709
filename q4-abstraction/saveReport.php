<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputFolder = __DIR__ . '/output';
    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));
    return $filePath;
}
