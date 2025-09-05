<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Street Food Order</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Street Food Order Form</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="Streetfoods2.php">
                    <div class="mb-3">
                        <label for="food_item" class="form-label">Select Food</label>
                        <select class="form-select" name="food_item" id="food_item" required>
                            <option value="">-- Choose a Food --</option>
                            <option value="Fish Balls">Fish Balls</option>
                            <option value="Kwek-Kwek">Kwek-Kwek</option>
                            <option value="Isaw">Isaw</option>
                            <option value="Banana Cue">Banana Cue</option>
                            <option value="Adidas">Adidas</option>
                            <option value="Turon">Turon</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="quantity" min="1" required>
                        <div class="form-text">Buy 10 or more to get a 10% discount!</div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Place Order</button>
                    
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
