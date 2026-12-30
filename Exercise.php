<?php
function calculateGrade($marks) {
    if ($marks >= 80 && $marks <= 100) {
        return "A";
    } elseif ($marks >= 70 && $marks <= 79) {
        return "B";
    } elseif ($marks >= 60 && $marks <= 69) {
        return "C";
    } elseif ($marks >= 50 && $marks <= 59) {
        return "D";
    } else {
        return "E";
    }
}

$name1 = "Abu";
$marks1 = 75;
$grade1 = calculateGrade($marks1);

echo "Name: $name1 <br>";
echo "Marks: $marks1 <br>";
echo "Grade: $grade1 <br><br>";

$name2 = "Raj";
$marks2 = 85;
$grade2 = calculateGrade($marks2);

echo "Name: $name2 <br>";
echo "Marks: $marks2 <br>";
echo "Grade: $grade2 <br>";
?>