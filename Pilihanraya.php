<?php
echo "<h2></h2>";

$language = "en";
$name = "Zakir";

echo "<h2>Voting Eligibility</h2>";
$Name = "Zakir";
$Citizenship = "malaysia";
$Age = 20;

if ($language == "en") {
echo "Hi, Good Morning " .$name;
}
else if ($language == "ms") {
echo "Hai, Selamat Pagi " .$name;
}
else {
echo "invalid language";
}

echo . "<br>". "<br>". "Name: " .$Name . "<br>";
echo "Age: " .$Age . "<br>";
echo "Citizenship: " .$Citizenship . "<br>";


if ($Citizenship == "malaysia" || $Citizenship == "Malaysia" && $Age >= 18) {
echo "<h3>You are eligible to vote.</h3>";
}
else if ($Age < 18 && $Citizenship == "malaysia" || $Citizenship == "Malaysia") {
echo "<h3>You are not eligible to vote because you are under 18 years old.</h3>";
}
else {
echo "<h3>You are not eligible to vote because you are not a citizen of Malaysia.</h3>";
}

?>