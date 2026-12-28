<?php
declare(strict_types=1);
require_once __DIR__ . '/Exportable.php';
function saveReport(Exportable $e, array $rows, string $basename): string {
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $rel = "output/{$basename}." . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $rel, $e->export($rows) . "\n");
    return $rel;
}
