<?php
// get_places.php

// Database connection
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'officenav';

$db = mysqli_connect($hostname, $username, $password, $database);

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

$collegeName = mysqli_real_escape_string($db, $_GET['college_name']);

$query = "SELECT id, place FROM hplaces WHERE info = '$collegeName'";
$result = mysqli_query($db, $query);


$places = array();
while ($row = mysqli_fetch_assoc($result)) {
    $places[] = array(
        'id' => $row['id'],
        'place' => $row['place']
    );
}

echo json_encode($places);

mysqli_close($db);
?>