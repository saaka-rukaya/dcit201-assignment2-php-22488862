<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 4: Abstraction

interface Exportable
{
    public function export(array $data): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nTotal records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $data): string
    {
        $columns = count($data) > 0 ? array_keys($data[0]) : [];

        $output = $this->formatHeader($columns);

        foreach ($data as $row) {
            $output .= $this->formatRow($row);
        }

        return $output . $this->formatFooter(count($data));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => (string) $value,
            $row
        )) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n"
            . "| " . implode(" | ", $columns) . " |\n"
            . "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => (string) $value,
            $row
        )) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $exporter,
    array $data,
    string $filename
): string {
    $outputDir = __DIR__ . "/output";

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filePath = $outputDir . "/" . basename($filename)
        . "." . $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($data));

    return "output/" . basename($filename)
        . "." . $exporter->getFileExtension();
}
