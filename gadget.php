<?php

$storename = "James' Gadget Galore";
$tax = 0.12;

$products = [
	'Wireless Mouse' => 1300,
	'Bluetooth Keyboard' => 2400,
	'Wireless Headset' => 3300,
	'OLED Monitor' => 6200,
	'Prebuilt PC' => 15000,
];

$firdiscountmin = 6000;
$firdiscount = 0.15;
$secdiscountmin = 3000;
$secdiscount = 0.10;

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/styles.css">
	<title>Gadget Store</title>
</head>
<body>
	<?php include 'includes/header.php'; ?>
	<table rules="all">
    <tr>
        <th>Product Name</th>
        <th>Original Price</th>
        <th>Discount Status</th>
        <th>Final Price</th>
    </tr>
    
	<?php foreach ($products as $name => $price) { ?>

		<?php
		$finalprice = $price;

	    if ($price > $firdiscountmin) {
	        $finalPrice = $price - ($price * $firdiscount);
	        $message = "15%  Discount Obtained!";
	    } elseif ($price > $secdiscountmin ) {
	    	$finalPrice = $price - ($price * $secdiscount);
	        $message = "10%  Discount Obtained!";
	    } else {
	    	$finalPrice = $price;
	        $message = "Sorry, no discount available :(";
	    }
	    ?>

    <tr>
        <td><?= $name ?></td>
        <td>P <?= $price ?></td>
        <td><?= $message ?></td>
        <td>P <?= $finalPrice ?></td>
    </tr>

	<?php } ?>

	</table>
	<br>
	<?php include 'includes/footer.php'; ?>

</body>
</html>