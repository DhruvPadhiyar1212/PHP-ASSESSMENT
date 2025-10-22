<?php
include 'db_connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$service = $_POST['service'];
$budget = $_POST['budget'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries (name, email, service, budget, message)
        VALUES ('$name', '$email', '$service', '$budget', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "<div style='text-align:center; font-family:Arial; margin-top:50px;'>
            <h2>✅ Inquiry submitted successfully!</h2>
            <a href='inquiries.php'>View All Inquiries</a><br><br>
            <a href='index.php'>Back to Home</a>
          </div>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
