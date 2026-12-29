<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 1: Encapsulation (Student Academic Record)

declare(strict_types=1);

require_once 'StudentRecord.php';

try {

    // Create a student record
    $student = new StudentRecord("12345678", "Perez Tsakele");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "-----------------------\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";


    // Adding valid scores
    echo "ADDING VALID SCORES\n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 203", 76.0));
    var_dump($student->addScore("MATH 121", 68.0));

    echo "\n";


    // Testing invalid scores
    echo "TESTING INVALID SCORES\n";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 205", 110.0));

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90.0));

    echo "Bad course code: ";
    var_dump($student->addScore("dcit201", 80.0));

    echo "\n";


    // Display course count and average
    echo "ACADEMIC SUMMARY\n";

    echo "Total Courses: " . $student->getCourseCount() . "\n";

    echo "Average Score: " . $student->getAverage() . "\n\n";


    // Display grades
    echo "COURSE GRADES\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";

    echo "DCIT 209: " . $student->getGrade("DCIT 209") . "\n\n";


    // Testing empty name
    echo "TESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    echo "\n";


    // Testing access to private scores
    echo "TESTING PRIVATE SCORES\n";

    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Error: Cannot access private scores from outside the class.\n";
    }

    echo "\n";


    // Testing readonly student ID
    echo "TESTING READONLY STUDENT ID\n";

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Error: Cannot modify a readonly student ID.\n";
    }

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();

}
?>