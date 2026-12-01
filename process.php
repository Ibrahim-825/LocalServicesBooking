
<?php
// Project: Local Services Booking
// Roll Number: 73
// Assignment 1 - Question 2

// Check which method was used
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $data = $_GET;
} else {
    $data = $_POST;
}

// Get form values safely
$name = htmlspecialchars($data["customer_name"] ?? "");
$email = htmlspecialchars($data["email"] ?? "");
$date = htmlspecialchars($data["booking_date"] ?? "");
$service = htmlspecialchars($data["service"] ?? "");
$urgency = htmlspecialchars($data["urgency"] ?? "");
$address = htmlspecialchars($data["address"] ?? "");
$roll = htmlspecialchars($data["roll_number"] ?? "");

$requirements = $data["requirements"] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Details</title>
</head>
<body>

<h1>Booking Submission Result</h1>

<p><strong>Customer Name:</strong> <?php echo $name; ?></p>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<p><strong>Booking Date:</strong> <?php echo $date; ?></p>
<p><strong>Selected Service:</strong> <?php echo $service; ?></p>
<p><strong>Urgency:</strong> <?php echo $urgency; ?></p>
<p><strong>Address:</strong> <?php echo $address; ?></p>
<p><strong>Roll Number:</strong> <?php echo $roll; ?></p>

<h3>Additional Requirements</h3>

<?php
if (!empty($requirements)) {
    foreach ($requirements as $item) {
        echo "<p>" . htmlspecialchars($item) . "</p>";
    }
} else {
    echo "<p>No additional requirements selected.</p>";
}
?>

</body>
</html>
