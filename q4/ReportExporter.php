<?php
declare(strict_types=1);
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
abstract class ReportExporter implements Exportable {
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string { return "Count: {$count} | " . $this->stamp($this->date); }
    final public function export(array $rows): string {
        $cols = $rows !== [] ? array_keys($rows[0]) : [];
        $out = [$this->formatHeader($cols)];
        foreach ($rows as $row) $out[] = $this->formatRow($row);
        $out[] = $this->formatFooter(count($rows));
        return implode("\n", $out);
    }
}
