<?php
session_start();
include '../db.php';

// Check if the user is logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Check if product ID is passed via GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare DELETE query
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to admin dashboard or product list after deletion
        header("Location: dashboard.php");
    } else {
        echo "Error deleting product.";
    }
} else {
    echo "No product ID provided.";
}
?>
