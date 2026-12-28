<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 4: Abstraction Testing

require_once 'ReportExporter.php';

$data = [
    ["Name" => "Ama", "Score" => 85, "Course" => "DCIT 201"],
    ["Name" => "Kojo", "Score" => 78, "Course" => "MATH 121"],
    ["Name" => "Esi", "Score" => 92, "Course" => "STAT 111"]
];

$csvExporter = new CsvExporter("Student Report", "2026-12-28");
$markdownExporter = new MarkdownExporter("Student Report", "2026-12-28");

echo "===== CSV REPORT =====\n\n";
echo $csvExporter->export($data);

echo "\n\n===== MARKDOWN REPORT =====\n\n";
echo $markdownExporter->export($data);

echo "\n\n===== SAVING REPORTS =====\n";

$csvFile = saveReport($csvExporter, $data, "student_report");
echo "CSV saved to: " . $csvFile . "\n";

$markdownFile = saveReport($markdownExporter, $data, "student_report");
echo "Markdown saved to: " . $markdownFile . "\n";

// Testing abstract class instantiation
echo "\nTESTING ABSTRACT CLASS:\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class.\n";
}

echo "\n===== END OF TEST =====\n";
