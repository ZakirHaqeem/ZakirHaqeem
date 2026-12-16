<?php
$age = 20;
$hasLicense = true;
// Comparison: ($age >= 18)
// Logical: &&, || 
if ($age >= 18 && $hasLicense == true) {
echo "You are allowed to drive.";
}
else {
echo "You are not allowed to drive.";
}
?>