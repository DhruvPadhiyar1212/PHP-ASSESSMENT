<!DOCTYPE html>
<html>
<head>
    <title>Client Inquiry Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Client Inquiry Form</h2>

    <form action="save_inquiry.php" method="post">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Service Needed:</label>
        <input type="text" name="service" required>

        <label>Budget:</label>
        <input type="number" name="budget" required>

        <label>Message:</label>
        <textarea name="message" rows="4" required></textarea>

        <input type="submit" value="Submit Inquiry">
    </form>

    <a href="index.php" class="back-link">⬅ Back to Home</a>
</div>
</body>
</html>
