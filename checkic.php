<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Color Picker</title>
</head>
<body>

<?php

function extractIC($nric)
{
    if (strlen($nric) != 12) {
        return "Invalid NRIC Format. NRIC must be 12 digits long.";
    }
    //Extract data
    $year = substr($nric, 0, 2);
    $month = substr($nric, 2, 2);
    $day = substr($nric, 4, 2);

    $lastDigit = substr($nric, -1);
    $gender = ($lastDigit % 2 != 0) ? "Male" : "Female";

    $dob_year = ($year > 26) ? "19" . $year : "20" . $year;

    $currentYear = date("Y");
    $age = $currentYear - $dob_year;

    $kod_negeri = substr($nric, 6, 2);

    if (in_array($kod_negeri,['01','21','22','23','24'])) {
        $state = "Johor";
    } elseif (in_array($kod_negeri,['11','45','46'])) {
        $state = "Terengganu";
    }
    elseif (in_array($kod_negeri,['03','28','29'])) {
        $state = "Kelantan";
    }
    else {
        $state = "Unknown";
    }

return "
<strong>IC Number: $nric</strong><br>
<strong>Date of Birth: $day - $month - $dob_year</strong><br>
<strong>Gender: $gender</strong><br>
<strong>Age: $age</strong><br>
<strong>Place of Birth: $state</strong><br>
";

}

echo extractIC("061226140751");

echo date("d/m/Y");
?>
</body>
</html>