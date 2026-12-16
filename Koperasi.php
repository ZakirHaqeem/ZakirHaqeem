<?php

$Quantity = 4;
$Price = 5;
$rate = 6;
$Discount = 2;

$Total = $Quantity * $Price;
$TotalAfterDisc = $Total - $Discount;
$SST = $TotalAfterDisc * ($rate/100);
$TotalFinal = $TotalAfterDisc + $SST;

echo "<h2>Koperasi PKT</h2>";

echo "Total: RM" . $Total;
echo "<br>";

echo "Total after discount: RM" . $TotalAfterDisc;
echo "<br>";

echo "SST: " . $rate . "%";
echo "<br>";

echo "Final Total: RM" . $TotalFinal;

?>