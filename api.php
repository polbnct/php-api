<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $snack = $_POST['snack'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? '';
    $cash = $_POST['cash'] ?? '';

    // chekk if any field is empty
    if (empty($quantity) || empty($cash)) {
        echo json_encode([
            'success' => false,
            'message' => 'Error: Please fill in all fields.'
        ]);
        exit;
    }

    // sanitize the inputs first and then validate
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
    $cash = filter_var($cash, FILTER_VALIDATE_FLOAT);
    $price = filter_var($price, FILTER_VALIDATE_FLOAT);

    if ($quantity === false || $cash === false || $price === false || $quantity <= 0) {
         echo json_encode([
            'success' => false,
            'message' => 'Error: Invalid input.'
        ]);
        exit;
    }

    $totalCost = $quantity * $price;

    // checking cash sufficiency
    if ($cash < $totalCost) {
        echo json_encode([
            'success' => false,
            'message' => 'Error: Insufficient cash. Total cost is ₱' . number_format($totalCost, 2)
        ]);
    } else {
        $change = $cash - $totalCost;
        echo json_encode([
            'success' => true,
            'message' => 'Transaction successful! Your change is ₱' . number_format($change, 2),
            'change' => $change
        ]);
    }
} else {
    // post request
    echo json_encode([
        'success' => false,
        'message' => 'Error: Invalid request method.'
    ]);
}
?>