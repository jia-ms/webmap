<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the link from the form input
    $link = $_POST['location'];
    $place = $_POST['place'];
    // Generate the QR code using an external library (e.g., QR Code Generator)
    require 'qrlib.php'; // Include the qrlib.php file

    $qrCodeData = $link;
    $qrCodeFile = 'qrcodes/' . uniqid() . '.png'; // Unique filename for each QR code
    QRcode::png($qrCodeData, $qrCodeFile);

    // Store the QR code filename and link in the database
    $db = mysqli_connect('localhost', 'root', '', 'officenav');

    // Check for database connection errors
    if (!$db) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Escape user input to prevent SQL injection
    $link = mysqli_real_escape_string($db, $link);
    $qrCodeFile = mysqli_real_escape_string($db, $qrCodeFile);

    // Insert data into the database
    $query = "INSERT INTO qr_codes (place,link,img) VALUES ('$place','$link','$qrCodeFile')";
    $result = mysqli_query($db, $query);

    // Check for database query errors
    if ($result) {
        echo "QR code generated and stored successfully!";
    } else {
        echo "Error: " . mysqli_error($db);
    }

    // Close the database connection
    mysqli_close($db);
}
?>

