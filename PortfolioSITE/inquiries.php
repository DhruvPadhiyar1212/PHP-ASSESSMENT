<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>All Inquiries</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Client Inquiries</h2>
    <a href="index.php" class="back-link">⬅ Back to Home</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Service</th>
            <th>Budget</th>
            <th>Message</th>
            <th>Date</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY created_at DESC");

        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['is_read'] == 0) {
                echo "<tr class='unread'>";
            } else {
                echo "<tr>";
            }

            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['service'] . "</td>";
            echo "<td>₹" . $row['budget'] . "</td>";
            echo "<td>" . $row['message'] . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }

        mysqli_close($conn);
        ?>
    </table>
</div>
</body>
</html>
