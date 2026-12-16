<?php
echo "<h2></h2>";

$language = "en";
$name = "Zakir";

echo "<h2>Voting Eligibility</h2>";
$Name = "Zakir";
$Citizenship = "Malaysia";
$Age = 19;

if ($language == "en") {
echo "Hi, Good Morning " .$name;
}
else if ($language == "ms") {
echo "Hai, Selamat Pagi " .$name;
}
else {
echo "invalid language";
}

echo  "<br>". "<br>". "Name: " .$Name . "<br>";
echo "Age: " .$Age . "<br>";
echo "Citizenship: " .$Citizenship . "<br>";


$status = ($Citizenship == "malaysia" || $Citizenship == "Malaysia") && $Age >= 18 ? "eligible" : "not eligible";
echo "<h3>You are $status to vote.</h3>";
?>