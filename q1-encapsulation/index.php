<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 1: Encapsulation (Student Academic Record)

declare(strict_types=1);

require_once 'StudentRecord.php';

try {

    // Create a student record
    $student = new StudentRecord("22444581", "Perez Tsakele");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "------------------------\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";


    // Adding valid scores
    echo "ADDING SCORES\n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 203", 76.0));
    var_dump($student->addScore("MATH 121", 68.0));
    var_dump($student->addScore("STAT 111", 52.0));


    // Testing invalid scores
    echo "\nTESTING INVALID ENTRIES\n";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 205", 110.0));

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90.0));

    echo "Bad course code: ";
    var_dump($student->addScore("dcit201", 80.0));


    // Displaying academic information
    echo "\nACADEMIC SUMMARY\n";

    echo "Number of courses: " . $student->getCourseCount() . "\n";

    echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";

    echo "Average Score: " . $student->getAverage() . "\n";


    // Displaying grades
    echo "\nCOURSE GRADES\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";
    echo "STAT 111: " . $student->getGrade("STAT 111") . "\n";

    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";


    // Testing empty name
    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }


    // Testing private scores
    echo "\nTESTING PRIVATE SCORES\n";

    try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores from outside the class.\n";
}


   // Testing readonly student ID
echo "\nTESTING READONLY STUDENT ID\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot modify readonly student ID.\n";
}

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();

}