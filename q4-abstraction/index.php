<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama', 'DCIT 201' => 85, 'DCIT 202' => 78],
    ['Student' => 'Kojo', 'DCIT 201' => 72, 'DCIT 202' => 81],
    ['Student' => 'Esi', 'DCIT 201' => 90, 'DCIT 202' => 88],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "CSV report:" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo "Markdown report:" . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $error) {
    echo 'Abstract class blocked: ' . $error->getMessage() . PHP_EOL;
}
