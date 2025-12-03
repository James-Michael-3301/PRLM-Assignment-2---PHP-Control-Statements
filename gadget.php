<?php
declare(strict_types=1);

//Almariego, James Michael E. | WD-201

$storename = "James' Gadget Galore";
$tax = 12;
global $tax;

$products = [
	'Looping Braided USB-C Cable' => ['price' => 500, 'stock' => 35 ],
 	'Wireless Mouse' => ['price' => 1300, 'stock' => 7 ],
	'YMAH Bluetooth Speakers' => ['price' => 2240, 'stock' => 10 ],
	'Bluetooth Keyboard' => ['price' => 2400, 'stock' => 5 ],
	'Wireless Headset' => ['price' => 3300, 'stock' => 12 ],
	'OLED Monitor' => ['price' => 6200, 'stock' => 2 ],
	'Low-End Prebuilt PC' => ['price' => 8500, 'stock' => 5 ],
	'Mid-Range Prebuilt PC' => ['price' => 15000 ,'stock' => 14 ],
	'Ergonomic Gaming Chair' => ['price' => 25000 ,'stock' => 0 ],
	'High-End Prebuilt Gaming PC' => ['price' => 33200, 'stock' => 3 ]
];

$firdiscountmin = 6000;
$firdiscount = 0.15;
$secdiscountmin = 3000;
$secdiscount = 0.10;

function get_reorder_message(int $stock): string {
	return $stock < 10 ? "Yes" : "No";
}

function get_total_value(float $price, int $qty): float {
	return $price * $qty;
}

function get_tax_due(float $price, int $qty, int $tax = 0): float {
	return ($price * $qty) * ($tax / 100);
}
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
        <th>Stock</th>
        <th>Reorder</th>
        <th>Discount Status</th>
        <th>Final Price</th>
        <th>Total Value</th>
        <th>Tax Due</th>
    </tr>

    <?php foreach ($products as $name => $data) { 

        $price = $data['price'];
        $stock = $data['stock'];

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
        <td>₱ <?= $price ?></td>
        <td><?= $stock ?></td>
        <td><?= get_reorder_message($stock) ?></td>
        <td><?= $message ?></td>
        <td>₱ <?= $finalPrice ?></td>
        <td>₱ <?= get_total_value($price, $stock) ?></td>
        <td>₱ <?= get_tax_due($price, $stock, $tax) ?></td>
    </tr>

	<?php } ?>

	</table>
	<br>
	<?php include 'includes/footer.php'; ?>

</body>
</html>