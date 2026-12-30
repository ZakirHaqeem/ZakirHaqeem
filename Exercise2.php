<?php
$items = $_GET['items'];
?>
<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Exercise 2</title>
    </head>
    <body>

    <h2>POS System</h2>

<a href = "Exercise2.php?items=Coffee">Coffee</a> ||
<a href = "Exercise2.php?items=Tea">Tea</a> ||   
<a href = "Exercise2.php?items=Cappucino">Cappucino</a> ||
<a href = "Exercise2.php?items=OrangeJuice">Orange Juice</a>
<hr>
      <?php
    switch ($items){
        case "Coffee":
            $price = 1.00;
            break;
        case "Tea":
            $price = 0.80;
            break;
        case "Cappucino":
            $price = 5.00;
            break;
        default:
            $price = 2.50;
        }
            $total = $price * 15;
        echo "Item Name: $items <br>";
        echo "Price per item: RM ". number_format($price, 2) . "<br>";
        echo "<br>Total: RM " . number_format($total, 2);
      ?>
</hr>
    </body>



