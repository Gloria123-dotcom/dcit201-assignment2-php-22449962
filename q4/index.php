<?php
declare(strict_types=1);
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['name' => 'Ama', 'score' => 88],
    ['name' => 'Kojo', 'score' => 76],
    ['name' => 'Efua', 'score' => 92],
];

$csv = new CsvExporter('Scores', '2026-12-28');
$md = new MarkdownExporter('Scores', '2026-12-28');

echo $csv->export($rows) . "\n\n" . $md->export($rows) . "\n";
echo "Saved: " . saveReport($csv, $rows, 'scores') . ", " . saveReport($md, $rows, 'scores') . "\n";

$ref = new ReflectionClass(ReportExporter::class);
echo "ReportExporter abstract: " . ($ref->isAbstract() ? 'yes' : 'no') . "\n";

try {
    eval('new ReportExporter("x", "2026-12-28");');
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter\n";
}
