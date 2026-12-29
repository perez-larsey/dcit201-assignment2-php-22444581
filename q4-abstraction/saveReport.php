<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . '/' . $basename . '.' . $e->getFileExtension();

    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Failed to save report: " . $filePath);
    }

    return $filePath;
}