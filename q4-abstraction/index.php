<?php
// Name: Albert Nagotey | Student ID: 224900079 | Question 4
declare(strict_types=1);

require __DIR__ . '/exporters.php';

$rows = [
    ['id' => '10000001', 'name' => 'Ama Mensah', 'score' => 85],
    ['id' => '10000002', 'name' => 'Kofi Boateng', 'score' => 72],
    ['id' => '10000003', 'name' => 'Efua Owusu', 'score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-28'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
