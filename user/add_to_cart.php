<?php
session_start();  // Start the session

include '../db.php';  // Include the database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Please log in to add items to the cart.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];
        $user_id = $_SESSION['user_id'];

        // ✅ Validate if the product exists in inventory
        $product_check = $conn->prepare("SELECT * FROM inventory WHERE id = ?");
        $product_check->bind_param("i", $product_id);
        $product_check->execute();
        $product_result = $product_check->get_result();

        if ($product_result->num_rows == 0) {
            echo "Product does not exist in inventory.";
            exit;
        }

        // ✅ Check if the item is already in the cart
        $check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $user_id, $product_id);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            // ✅ Update quantity
            $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
            $update->bind_param("ii", $user_id, $product_id);
            if (!$update->execute()) {
                echo "Error updating cart: " . $update->error;
                exit;
            }
        } else {
            // ✅ Insert into cart
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            if (!$stmt) {
                echo "Error preparing statement: " . $conn->error;
                exit;
            }
            $stmt->bind_param("ii", $user_id, $product_id);
            if (!$stmt->execute()) {
                echo "Error executing statement: " . $stmt->error;
                exit;
            }
        }

        // Store success message in session
        $_SESSION['cart_message'] = "Item added to your cart successfully!";

        // Redirect to the index page or wherever you want
        header("Location: ../index.php"); 
        exit;
    } else {
        echo "No product ID specified.";
        exit;
    }
} else {
    echo "Invalid request method.";
    exit;
}
