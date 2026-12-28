<?php
declare(strict_types=1);
require_once __DIR__ . '/ReportExporter.php';
class MarkdownExporter extends ReportExporter {
    public function getFileExtension(): string { return 'md'; }
    protected function formatHeader(array $columns): string {
        return "# {$this->title}\n\n| " . implode(' | ', $columns) . " |\n| " . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    }
    protected function formatRow(array $row): string { return '| ' . implode(' | ', $row) . ' |'; }
}
