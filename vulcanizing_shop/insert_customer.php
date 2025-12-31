<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['customer_name'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO Customer (FullName, PhoneNumber) VALUES ('$name', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "Customer added successfully! <a href='index.php'>Go Back</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>