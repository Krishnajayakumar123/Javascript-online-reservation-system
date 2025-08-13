<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get form data safely
$name        = $_POST["name"];
$age         = $_POST["age"];
$gender      = $_POST["gender"];
$datee       = $_POST["datee"];
$boarding    = $_POST["boarding"];
$destination = $_POST["destination"];
$address     = $_POST["address"];
$pincode     = $_POST["pincode"];
$altnum      = $_POST["altnum"];

// Database connection
$conn = mysqli_connect("localhost", "root", "", "register");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert query (No extra comma!)
$sql = "INSERT INTO userdetails 
        (Namee, Age, Gender, datee, Boarding, Destination, Addresss, Pincode, AlternateNo) 
        VALUES 
        ('$name', '$age', '$gender', '$datee', '$boarding', '$destination', '$address', '$pincode', '$altnum')";

// Execute query
if (mysqli_query($conn, $sql)) {
    echo "✅ Data inserted successfully!";
} else {
    echo "❌ Error inserting data: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
