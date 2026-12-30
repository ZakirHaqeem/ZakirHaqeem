<?php

echo "<h2>For Loop</h2>";
for ($x = 0; $x <= 10; $x += 2) {
echo "Even number: $x <br>";
}

echo "<hr>";
echo "<h2>While Loop</h2>";
$i = 1;
while ($i <= 5) {
echo "The number is: $i <br>";
$i++; // IMPORTANT: Increment to avoid infinite loop!
}

echo "<hr>";
echo "<h2>Do While Loop</h2>";
$b = 1;
do {
echo "The number is: $b <br>";
$b++;
} while ($b <= 5);

?>