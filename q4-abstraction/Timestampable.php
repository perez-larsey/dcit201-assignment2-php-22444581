<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}