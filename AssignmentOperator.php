<?php
// Using Shorthand Assignment Operators
$x = 15; // Assigns the value 15
echo $x . "<br>";

$x += 15; // Addition assignment (x = x + 15)
echo $x . "<br>";

$x -= 15; // Subtraction assignment (x = x - 15)
echo $x . "<br>";

$x *= 15; // Multiplication assignment (x = x * 15)
echo $x . "<br>";

$x /= 15; // Division assignment (x = x / 15)
echo $x . "<br>";

$x %= 15; // Modulus assignment (x = x % 15)
echo $x . "<br>";

echo "<h2>Equal vs Identical operators</h2>";
$umur = 19;
$age = "15";

if ($umur == $age) {
    echo "True";
} else {
    echo "False";
}


?>