<?php
echo "<h2>Numeric Array</h2>";

// Creating a numeric array
$colors = ["Red", "Green", "Blue", "Pink"];

$colors[] = "Yellow"; // Adding a new element to the array
$colors[] = "Purple"; // Adding another new element to the array
$colors[] = "Magenta";

$colors[1] = "Hijau"; // Modifying an existing element in the array

echo $colors[5]. "<br>"; // Output: Purple
echo "<br><br>";

for ($i = 0; $i < count($colors); $i++) {
    echo "Color: " . $colors[$i] . "<br>";
}

echo "<h2>Associative Array</h2>";

$student_age = [
"Abu" => 20,
"Raj" => 22,
"Nilam" => 19,
"Fareez" => 30,
];
echo "Abu is " . $student_age["Abu"] . " years old.";
echo "<br><br>";

foreach ($student_age as $name => $age) {
    echo "$name is $age years old.<br>";
}

echo "<h2>Multidimensional Array</h2>";

$students = [
["Abu", 20, "Perak"],
["Raj", 22, "Johor"],
["Nilam", 19, "Kedah"]
];
// Accessing: [Row][Column]
echo "Name: " . $students[0][0]; // Output: Abu
echo "<br>";
echo "State: " . $students[0][2]; // Output: Perak
echo"<br>";
echo "Age: " . $students[0][1]; // Output: 20

foreach ($students as $data) {
    echo "<br> Name: " . $data[0] . 
    "<br> Age: " . $data[1].
     "<br> State: " . $data[2]. "<br><br>";
}

?>