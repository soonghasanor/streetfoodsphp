<?php
$food = $_POST['food_item'] ?? '';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$unit_price = 0;

if ($food == "Fish Balls") {
    $unit_price = 20;
} elseif ($food == "Kwek-Kwek") {
    $unit_price = 30;
} elseif ($food == "Isaw") {
    $unit_price = 25;
} elseif ($food == "Banana Cue") {
    $unit_price = 15;
} elseif ($food == "Adidas") {
    $unit_price = 35;
} elseif ($food == "Turon") {
    $unit_price = 20;
} else {
    $error = "Invalid food item selected.";
}

$total_price = $unit_price * $quantity;

$discount = 0;
if ($quantity >= 10) {
    $discount = $total_price * 0.10;
}

$final_price = $total_price - $discount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Order Summary</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center">
                        <?= $error ?>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item">
                            <strong>Food:</strong> <?= htmlspecialchars($food) ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Quantity:</strong> <?= $quantity ?> pcs
                        </li>
                        <li class="list-group-item">
                            <strong>Price per Piece:</strong> PHP <?= number_format($unit_price, 2) ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Total Price:</strong> PHP <?= number_format($total_price, 2) ?>
                        </li>
                        <?php if ($discount > 0): ?>
                            <li class="list-group-item text-success">
                                <strong>Discount (10%):</strong> -PHP <?= number_format($discount, 2) ?>
                            </li>
                        <?php endif; ?>
                        <li class="list-group-item">
                            <strong>Final Price to Pay:</strong> PHP <?= number_format($final_price, 2) ?>
                        </li>
                    </ul>
                <?php endif; ?>

                <a href="Streetfoods1.php" class="btn btn-primary w-100">← Back to Order Page</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
