<?php
// Σύνδεση με τη βάση δεδομένων MySQL
$conn = mysqli_connect("127.0.0.1", "root", "root", "recipe_social_network", 8889);
// Έλεγχος αν η σύνδεση απέτυχε
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>