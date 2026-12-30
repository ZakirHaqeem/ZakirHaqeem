<?php
function greetStudent($name)
{
    echo "Hello $name, welcome to Full Stack class <br>";
}

function greetStudentClass($name, $class) {
    echo "Hello $name , from class $class <br>";
}

$name = ["Zakir", "Ali", "Abu", "Leo", "Aminah"];

$studentClass = "DIT4X";

foreach ($name as $studentName) {
    greetStudent($studentName);
    echo "<hr>";
}

greetStudentClass("Zakir", "DIT4X");

echo "<h2>Return Value</h2>";

function calculateTotal($price, $quantity) {
$total = $price * $quantity;
return $total; // Sends the result back
}
$bill = calculateTotal(10, 5);
echo "Total Bill: RM " . $bill;



echo "<h2>BMI Checker</h2>";

function calculateBMI($weight, $height) {
    $BMI = $weight / ($height * $height);
    return $BMI;
}

$weight = 90; // in kg
$height = 1.68; // in meters

$BMI = calculateBMI($weight, $height);
echo "Your BMI is: " . number_format($BMI, 2);

function bmiDesc($BMI) {
    if ($BMI < 18.5) {
        return "Underweight";
    } elseif ($BMI >= 18.5 && $BMI < 24.9) {
        return "Normal weight";
    } elseif ($BMI >= 25 && $BMI < 29.9) {
        return "Overweight";
    } else {
        return "Obesity";
    }
}

echo "<br> You are: " . bmiDesc($BMI);

echo "<hr>";
echo "<h2>Built in Function</h2>";

echo "Strlen <br>";
$password = "Hai";

$checkPassword = strlen($password);
echo $checkPassword;

if ($checkPassword >= 8) {
    echo "<br> Pendaftaran Dibenarkan";
} else {
    echo "<br> Pass kurang dari 8 aksara";
}

echo "<br>";
echo strtolower($password);

?>