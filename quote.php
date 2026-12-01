
<?php
// Project: Local Services Booking
// Student Name: Your Name
// Roll Number: 73
// Assignment 1 - Question 3

// Service prices
$pipeRepair = 1000;
$wiringRepair = 2000;
$acInspection = 800;

// Calculate subtotal
$subtotal = $pipeRepair + $wiringRepair + $acInspection;

// Calculate handling charge using roll number
$rollNumber = 73;
$handlingCharge = $rollNumber * 25;

// Calculate grand total
$grandTotal = $subtotal + $handlingCharge;

// Get current date
$currentDate = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Quotation</title>
</head>
<body>

    <h1>Local Services Booking</h1>
    <h2>Customer Price Quotation</h2>

    <p><strong>Date:</strong> <?php echo $currentDate; ?></p>

    <table border="1" cellpadding="10">
        <tr>
            <th>Service</th>
            <th>Price (Rs.)</th>
        </tr>

        <tr>
            <td>Pipe Repair</td>
            <td><?php echo $pipeRepair; ?></td>
        </tr>

        <tr>
            <td>Wiring Repair</td>
            <td><?php echo $wiringRepair; ?></td>
        </tr>

        <tr>
            <td>AC Inspection</td>
            <td><?php echo $acInspection; ?></td>
        </tr>

        <tr>
            <th>Subtotal</th>
            <th><?php echo $subtotal; ?></th>
        </tr>

        <tr>
            <td>Handling Charge (73 × 25)</td>
            <td><?php echo $handlingCharge; ?></td>
        </tr>

        <tr>
            <th>Grand Total</th>
            <th><?php echo $grandTotal; ?></th>
        </tr>
    </table>

</body>
</html>
