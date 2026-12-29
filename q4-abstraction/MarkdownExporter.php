<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        if (empty($columns)) {
            return $output;
        }

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => str_replace("|", "\\|", (string) $value),
            $row
        )) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}