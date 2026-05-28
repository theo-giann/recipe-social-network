<?php
include "config.php";
// Μήνυμα που εμφανίζεται στον χρήστη μετά την εγγραφή
$message = "";
// Έλεγχος αν η φόρμα έχει σταλεί
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
// Κρυπτογράφηση του κωδικού πριν αποθηκευτεί στη βάση
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
 // Εισαγωγή νέου χρήστη στη βάση δεδομένων
    $sql = "INSERT INTO users (username, email, password) 
            VALUES ('$username', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Account created successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Recipe Social Network</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Recipe Social Network</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="add_recipe.php">Add Recipe</a>
    </nav>
</header>

<main>
    <h2>Create Account</h2>

    <p><?php echo $message; ?></p>

    <form method="POST" action="register.php" onsubmit="return validateRegisterForm()">
      <input type="text" id="username" name="username" placeholder="Username" required>
    <br><br>

<input type="email" id="email" name="email" placeholder="Email" required>        
<br><br>

<input type="password" id="password" name="password" placeholder="Password" required>       
 <br><br>

        <button type="submit">Register</button>
    </form>
</main>
    <script src="script.js"></script>
</body>
</html>