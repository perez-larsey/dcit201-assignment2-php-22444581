<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';


// Student scores
$rows = [
    [
        "Student" => "Perez",
        "Student ID" => "22444581",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student" => "John",
        "Student ID" => "22444582",
        "Course" => "DCIT 203",
        "Score" => 76
    ],
    [
        "Student" => "Mary",
        "Student ID" => "22444583",
        "Course" => "MATH 121",
        "Score" => 68
    ]
];

$date = date("Y-m-d");


// Create exporters
$csvExporter = new CsvExporter("Student Lab Scores", $date);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    $date
);


// Export CSV
echo "CSV REPORT\n";
echo "----------------------\n";

$csvReport = $csvExporter->export($rows);

echo $csvReport;


// Export Markdown
echo "\nMARKDOWN REPORT\n";
echo "----------------------\n";

$markdownReport = $markdownExporter->export($rows);

echo $markdownReport;


// Save both reports
echo "\nSAVING REPORTS\n";
echo "----------------------\n";

$csvFile = saveReport(
    $csvExporter,
    $rows,
    "student_scores"
);

$markdownFile = saveReport(
    $markdownExporter,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvFile . "\n";

echo "Markdown saved to: " . $markdownFile . "\n";


// Test abstract class
echo "\nTESTING ABSTRACT CLASS\n";

try {

    $report = new ReportExporter(
        "Test Report",
        $date
    );

} catch (Error $e) {

    echo "Error: Cannot instantiate an abstract class.\n";

}

echo "\n--- DIAGNOSTIC ---\n";

echo "Current directory: " . __DIR__ . "\n";

echo "CSV file exists: ";
var_dump(file_exists(__DIR__ . "/output/student_scores.csv"));

echo "Markdown file exists: ";
var_dump(file_exists(__DIR__ . "/output/student_scores.md"));

echo "Output folder exists: ";
var_dump(is_dir(__DIR__ . "/output"));